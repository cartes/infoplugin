<template>
  <div class="color-picker-container p-4 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl w-64 text-[10px]">
    <div class="flex flex-col gap-4">
      <!-- Color Preview & Hex -->
      <div class="flex items-center gap-3">
        <div 
          class="w-10 h-10 rounded-lg shadow-inner border border-white/10" 
          :style="{ backgroundColor: localColor }"
        ></div>
        <div class="flex-1">
          <label class="text-slate-300 uppercase font-black tracking-widest mb-1 block">HEX</label>
          <input 
            v-model="hexValue" 
            type="text" 
            class="w-full bg-slate-800 border-none outline-none rounded-md px-2 py-1.5 text-white font-mono uppercase focus:ring-1 focus:ring-teal-500"
            @input="updateFromHex"
          />
        </div>
      </div>

      <!-- Built-in native picker for the "Disc/Spectrum" feel -->
      <div class="relative group">
        <label class="text-slate-300 uppercase font-black tracking-widest mb-1 block">Espectro</label>
        <input 
          type="color" 
          v-model="localColor" 
          class="w-full h-8 bg-transparent border-none cursor-pointer rounded-lg overflow-hidden"
          @input="updateFromPicker"
        />
      </div>

      <!-- RGB Sliders -->
      <div class="flex flex-col gap-2">
        <label class="text-slate-300 uppercase font-black tracking-widest block">Canales RGB</label>
        
        <div v-for="channel in ['r', 'g', 'b']" :key="channel" class="flex items-center gap-3">
          <span class="w-2 uppercase text-slate-400 font-bold">{{ channel }}</span>
          <input 
            type="range" 
            v-model.number="rgb[channel]" 
            min="0" 
            max="255" 
            class="flex-1 accent-teal-500 h-1 bg-slate-800 rounded-lg appearance-none cursor-pointer"
            @input="updateFromRgb"
          />
          <span class="w-6 text-right text-slate-300 font-mono">{{ rgb[channel] }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: '#2dd4bf'
  }
});

const emit = defineEmits(['update:modelValue']);

const localColor = ref(props.modelValue);
const hexValue = ref(props.modelValue);
const rgb = ref({ r: 45, g: 212, b: 191 });

const hexToRgb = (hex) => {
  const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
  return result ? {
    r: parseInt(result[1], 16),
    g: parseInt(result[2], 16),
    b: parseInt(result[3], 16)
  } : null;
};

const rgbToHex = (r, g, b) => {
  return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
};

const updateFromPicker = () => {
  hexValue.value = localColor.value.toUpperCase();
  const res = hexToRgb(localColor.value);
  if (res) {
    rgb.value = res;
  }
  emit('update:modelValue', localColor.value);
};

const updateFromHex = () => {
  if (/^#[0-9A-F]{6}$/i.test(hexValue.value)) {
    localColor.value = hexValue.value;
    const res = hexToRgb(hexValue.value);
    if (res) {
      rgb.value = res;
    }
    emit('update:modelValue', hexValue.value);
  }
};

const updateFromRgb = () => {
  const hex = rgbToHex(rgb.value.r, rgb.value.g, rgb.value.b);
  localColor.value = hex;
  hexValue.value = hex;
  emit('update:modelValue', hex);
};

watch(() => props.modelValue, (newVal) => {
  if (newVal !== localColor.value) {
    localColor.value = newVal;
    hexValue.value = newVal;
    const res = hexToRgb(newVal);
    if (res) {
      rgb.value = res;
    }
  }
});

onMounted(() => {
  const res = hexToRgb(localColor.value);
  if (res) {
    rgb.value = res;
  }
});
</script>

<style scoped>
input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 12px;
  height: 12px;
  background: #2dd4bf;
  cursor: pointer;
  border-radius: 50%;
  border: 2px solid #0f172a;
}

input[type="color"]::-webkit-color-swatch-wrapper {
	padding: 0;
}
input[type="color"]::-webkit-color-swatch {
	border: none;
  border-radius: 8px;
}
</style>
