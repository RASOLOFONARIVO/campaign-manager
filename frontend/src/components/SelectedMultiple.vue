<template>
    <div class="relative w-full" ref="dropdownRef">
        <input type="text" v-model="search" placeholder="Rechercher..." class="w-full border rounded p-2"
            @focus="showOptions" />
        <ul v-if="showDropdown && options.length"
            class="absolute z-10 bg-white border rounded mt-1 w-full max-h-40 overflow-y-auto">
            <li v-for="opt in options" :key="opt.id" class="px-3 py-2 hover:bg-gray-100 cursor-pointer"
                @click="toggleSelect(opt)">
                <input type="checkbox" :checked="selectedIds.includes(opt.id)" class="mr-2" />
                {{ opt.name }}
            </li>
        </ul>
        <div class="mt-2 flex flex-wrap gap-2">
            <span v-for="s in selected" :key="s.id" class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">
                {{ s.name }}
            </span>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    modelValue: Array,
    options: Array
});

const emit = defineEmits(['update:modelValue', 'search-updated']);

const search = ref('');
const selected = ref([...props.modelValue]);
const showDropdown = ref(false);
const dropdownRef = ref(null);

watch(() => props.modelValue, (newVal) => {
    selected.value = [...newVal];
});

const selectedIds = computed(() => selected.value.map(s => s.id));
const options = computed(() => {
    console.log('Options prop:', props.options);
    return props.options || [];
});

const showOptions = () => {
    showDropdown.value = true;
};

const toggleSelect = (opt) => {
    if (selectedIds.value.includes(opt.id)) {
        selected.value = selected.value.filter(s => s.id !== opt.id);
    } else {
        selected.value.push(opt);
    }
    emit('update:modelValue', selected.value);
};


const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    showDropdown.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});


watch(search, (newVal) => {
    emit('search-updated', newVal);
});
</script>
