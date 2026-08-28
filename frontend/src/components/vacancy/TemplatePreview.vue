<script setup lang="ts">
import { ref, computed } from 'vue';
import { Copy, Download, Printer, Edit3, Eye, Check } from 'lucide-vue-next';
import { copyToClipboard, downloadAsFile, printVacancy } from '../../utils/exportHelpers';
import { useToastStore } from '../../stores/toast';

const props = defineProps<{
  content: string;
  isEditable?: boolean;
  positionTitle?: string;
  companyName?: string;
}>();

const emit = defineEmits<{
  (e: 'update:content', val: string): void;
}>();

const toast = useToastStore();
const activeTab = ref<'preview' | 'edit'>('preview');
const copied = ref(false);

const handleCopy = async () => {
  const success = await copyToClipboard(props.content);
  if (success) {
    copied.value = true;
    toast.success('Vacancy announcement copied to clipboard!');
    setTimeout(() => {
      copied.value = false;
    }, 2500);
  } else {
    toast.error('Failed to copy text.');
  }
};

const handleDownload = () => {
  const filename = `${(props.positionTitle || 'job-vacancy').toLowerCase().replace(/\s+/g, '-')}-announcement.txt`;
  downloadAsFile(filename, props.content);
  toast.success('Downloaded announcement file.');
};

const handlePrint = () => {
  printVacancy(props.content, props.positionTitle || 'Job Vacancy');
};

const updateText = (e: Event) => {
  const target = e.target as HTMLTextAreaElement;
  emit('update:content', target.value);
};

// Render simple markdown into clean HTML view
const formattedHtml = computed(() => {
  if (!props.content) return '';
  const lines = props.content.split('\n');
  let html = '';
  let inList = false;

  for (let line of lines) {
    const trimmed = line.trim();

    if (trimmed.startsWith('## ')) {
      if (inList) { html += '</ul>'; inList = false; }
      html += `<h2 class="text-2xl font-bold text-slate-900 tracking-tight mt-1 mb-2">${escape(trimmed.substring(3))}</h2>`;
    } else if (trimmed.startsWith('### ')) {
      if (inList) { html += '</ul>'; inList = false; }
      html += `<h3 class="text-xl font-bold text-indigo-600 mb-4">${escape(trimmed.substring(4))}</h3>`;
    } else if (trimmed.startsWith('**') && trimmed.endsWith('**')) {
      if (inList) { html += '</ul>'; inList = false; }
      html += `<h4 class="text-sm font-bold uppercase tracking-wider text-slate-700 mt-5 mb-2">${escape(trimmed.slice(2, -2))}</h4>`;
    } else if (trimmed.startsWith('* ')) {
      if (!inList) {
        html += '<ul class="space-y-1.5 list-disc list-inside text-slate-700 text-sm mb-3 pl-1">';
        inList = true;
      }
      html += `<li class="leading-relaxed">${escape(trimmed.substring(2))}</li>`;
    } else if (trimmed.length === 0) {
      if (inList) { html += '</ul>'; inList = false; }
      html += '<div class="h-2"></div>';
    } else {
      if (inList) { html += '</ul>'; inList = false; }
      html += `<p class="text-slate-700 text-sm leading-relaxed mb-1">${escape(trimmed)}</p>`;
    }
  }

  if (inList) { html += '</ul>'; }
  return html;
});

function escape(text: string): string {
  return text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');
}
</script>

<template>
  <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col h-full">
    <!-- Preview Header Controls -->
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 bg-slate-50/90 border-b border-slate-200/80">
      <div class="flex items-center gap-2">
        <div class="flex items-center p-1 bg-slate-200/80 rounded-xl">
          <button
            type="button"
            @click="activeTab = 'preview'"
            :class="[
              'flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg transition-all',
              activeTab === 'preview'
                ? 'bg-white text-slate-900 shadow-2xs'
                : 'text-slate-600 hover:text-slate-900',
            ]"
          >
            <Eye class="w-3.5 h-3.5" />
            Formatted View
          </button>
          <button
            v-if="isEditable"
            type="button"
            @click="activeTab = 'edit'"
            :class="[
              'flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg transition-all',
              activeTab === 'edit'
                ? 'bg-white text-indigo-600 shadow-2xs'
                : 'text-slate-600 hover:text-slate-900',
            ]"
          >
            <Edit3 class="w-3.5 h-3.5" />
            Manual Editor
          </button>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="handleCopy"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg shadow-2xs transition-colors"
          title="Copy content"
        >
          <Check v-if="copied" class="w-3.5 h-3.5 text-emerald-600" />
          <Copy v-else class="w-3.5 h-3.5" />
          <span>{{ copied ? 'Copied!' : 'Copy' }}</span>
        </button>

        <button
          type="button"
          @click="handleDownload"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg shadow-2xs transition-colors"
          title="Download as text file"
        >
          <Download class="w-3.5 h-3.5" />
          <span>Download</span>
        </button>

        <button
          type="button"
          @click="handlePrint"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 rounded-lg shadow-2xs transition-colors"
          title="Print preview"
        >
          <Printer class="w-3.5 h-3.5" />
          <span>Print</span>
        </button>
      </div>
    </div>

    <!-- Content Area -->
    <div class="p-6 flex-1 min-h-[380px] overflow-y-auto">
      <!-- Formatted View -->
      <div
        v-if="activeTab === 'preview'"
        class="prose max-w-none bg-gradient-to-b from-white to-slate-50/50 p-6 rounded-xl border border-slate-100 shadow-2xs"
        v-html="formattedHtml"
      />

      <!-- Manual Editor View -->
      <div v-else class="flex flex-col h-full space-y-2">
        <p class="text-xs text-slate-500 italic">
          Tip: You can edit the text directly before saving. Formatting follows standard markdown.
        </p>
        <textarea
          :value="content"
          @input="updateText"
          rows="18"
          class="w-full flex-1 p-4 font-mono text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-hidden leading-relaxed resize-y"
          placeholder="Enter or edit generated vacancy text..."
        />
      </div>
    </div>
  </div>
</template>
