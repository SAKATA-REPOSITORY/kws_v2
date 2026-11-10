<script setup lang="ts">
import StarterKit from '@tiptap/starter-kit';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import {
    Bold,
    Heading2,
    Italic,
    List,
    Quote,
    Redo,
    Undo,
} from 'lucide-vue-next';
import { onBeforeUnmount, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue?: string;
        placeholder?: string;
        singleLine?: boolean;
    }>(),
    {
        modelValue: '',
        placeholder: 'Ketik konten di sini...',
        singleLine: false,
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            heading: {
                levels: [1, 2, 3],
            },
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-sm dark:prose-invert focus:outline-none min-h-[80px] p-3 text-xs leading-relaxed text-zinc-900 dark:text-zinc-100',
        },
    },
    onUpdate: ({ editor }) => {
        if (editor.isEmpty) {
            emit('update:modelValue', '');
            return;
        }
        if (props.singleLine) {
            emit('update:modelValue', editor.getText());
        } else {
            // Emit HTML for rich rendering, or fallback
            emit('update:modelValue', editor.getHTML());
        }
    },
});

watch(
    () => props.modelValue,
    (newVal) => {
        if (!editor.value) return;
        const currentHtml = editor.value.getHTML();
        const currentText = editor.value.getText();
        if (currentHtml !== newVal && currentText !== newVal) {
            editor.value.commands.setContent(newVal || '', {
                emitUpdate: false,
            });
        }
    },
);

onBeforeUnmount(() => {
    editor.value?.destroy();
});
</script>

<template>
    <div
        class="overflow-hidden rounded-2xl border border-zinc-200 bg-white transition-colors focus-within:border-[#1B4D20] focus-within:ring-1 focus-within:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:focus-within:border-[#F5B800]"
    >
        <!-- TipTap Toolbar -->
        <div
            v-if="editor && !singleLine"
            class="flex flex-wrap items-center gap-0.5 border-b border-zinc-100 bg-zinc-50 p-1.5 dark:border-zinc-700/60 dark:bg-zinc-900/60"
        >
            <button
                type="button"
                class="rounded-lg p-1.5 text-xs transition"
                :class="
                    editor.isActive('bold')
                        ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                        : 'text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800'
                "
                title="Tebal (Bold)"
                @click="editor.chain().focus().toggleBold().run()"
            >
                <Bold class="h-3.5 w-3.5" />
            </button>
            <button
                type="button"
                class="rounded-lg p-1.5 text-xs transition"
                :class="
                    editor.isActive('italic')
                        ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                        : 'text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800'
                "
                title="Miring (Italic)"
                @click="editor.chain().focus().toggleItalic().run()"
            >
                <Italic class="h-3.5 w-3.5" />
            </button>
            <div class="mx-1 h-3.5 w-px bg-zinc-200 dark:bg-zinc-700" />
            <button
                type="button"
                class="rounded-lg p-1.5 text-xs transition"
                :class="
                    editor.isActive('heading', { level: 2 })
                        ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                        : 'text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800'
                "
                title="Heading 2"
                @click="
                    editor.chain().focus().toggleHeading({ level: 2 }).run()
                "
            >
                <Heading2 class="h-3.5 w-3.5" />
            </button>
            <button
                type="button"
                class="rounded-lg p-1.5 text-xs transition"
                :class="
                    editor.isActive('bulletList')
                        ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                        : 'text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800'
                "
                title="Daftar Poin"
                @click="editor.chain().focus().toggleBulletList().run()"
            >
                <List class="h-3.5 w-3.5" />
            </button>
            <button
                type="button"
                class="rounded-lg p-1.5 text-xs transition"
                :class="
                    editor.isActive('blockquote')
                        ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                        : 'text-zinc-600 hover:bg-zinc-200 dark:text-zinc-300 dark:hover:bg-zinc-800'
                "
                title="Kutipan (Quote)"
                @click="editor.chain().focus().toggleBlockquote().run()"
            >
                <Quote class="h-3.5 w-3.5" />
            </button>
            <div class="mx-1 h-3.5 w-px bg-zinc-200 dark:bg-zinc-700" />
            <button
                type="button"
                :disabled="!editor.can().undo()"
                class="rounded-lg p-1.5 text-xs text-zinc-600 transition hover:bg-zinc-200 disabled:opacity-40 dark:text-zinc-300 dark:hover:bg-zinc-800"
                title="Undo"
                @click="editor.chain().focus().undo().run()"
            >
                <Undo class="h-3.5 w-3.5" />
            </button>
            <button
                type="button"
                :disabled="!editor.can().redo()"
                class="rounded-lg p-1.5 text-xs text-zinc-600 transition hover:bg-zinc-200 disabled:opacity-40 dark:text-zinc-300 dark:hover:bg-zinc-800"
                title="Redo"
                @click="editor.chain().focus().redo().run()"
            >
                <Redo class="h-3.5 w-3.5" />
            </button>
        </div>

        <!-- Editable Area -->
        <EditorContent :editor="editor" />
    </div>
</template>
