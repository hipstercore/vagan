<script setup>
import InfoTooltip from '@/Components/InfoTooltip.vue';

defineProps({
    value: {
        type: String,
    },
    tooltip: {
        type: String,
        default: null,
    },
});
</script>

<template>
    <label class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
        <InfoTooltip v-if="tooltip" :text="tooltip" />
    </label>
</template>
