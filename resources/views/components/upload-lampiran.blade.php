@props(['sisa' => 5, 'label' => 'Lampiran'])

<div x-data="{ files: [] }">
    <label class="flex flex-col items-center justify-center gap-2 p-6 text-center cursor-pointer rounded-xl border-2 border-dashed border-indigo-300 bg-indigo-50/40 hover:bg-indigo-50 transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-9 h-9 text-indigo-600">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
        </svg>
        <span class="font-semibold text-gray-700">{{ $label }}</span>
        <span class="text-sm text-gray-500"
              x-text="files.length ? files.length + ' berkas dipilih' : 'Pilih berkas dari perangkat (maks. {{ $sisa }} berkas, 10 MB per berkas)'"></span>
        <input type="file" name="lampiran[]" multiple class="hidden"
               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip"
               x-on:change="files = Array.from($event.target.files)">
    </label>

    <ul x-show="files.length" class="mt-2 text-sm text-gray-600 list-disc list-inside">
        <template x-for="(f, i) in files" :key="i">
            <li x-text="f.name"></li>
        </template>
    </ul>
</div>