<script setup>
defineProps({
    text: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <span class="group relative ml-1.5 inline-flex">
        <svg
            tabindex="0"
            class="h-4 w-4 cursor-help text-gray-500 outline-none hover:text-gray-300 focus:text-gray-300"
            viewBox="0 0 20 20"
            fill="currentColor"
        >
            <path
                fill-rule="evenodd"
                d="M18 10A8 8 0 1 1 2 10a8 8 0 0 1 16 0Zm-7-3.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a1 1 0 0 0 0 2h.25v3H9a1 1 0 1 0 0 2h2.5a1 1 0 1 0 0-2h-.25v-4A1 1 0 0 0 10.25 9H9Z"
                clip-rule="evenodd"
            />
        </svg>
        <span
            class="pointer-events-none absolute left-1/2 top-full z-10 mt-2 w-56 -translate-x-1/2 rounded-md bg-gray-900 px-3 py-2 text-xs font-normal normal-case leading-snug text-gray-100 opacity-0 shadow-lg ring-1 ring-gray-700 transition-opacity duration-150 group-hover:opacity-100 group-focus-within:opacity-100"
        >
            {{ text }}
        </span>
    </span>
</template>
