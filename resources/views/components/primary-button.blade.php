<button {{ $attributes->merge(['type' => 'submit', 'class' => 'flex flex-col border border-[#2563EB] text-[#2563EB] mt-4 text-align-center items-center px-20 py-2 rounded-lg text-sm font-semibold hover:bg-[#2563EB] hover:text-white transition']) }}>
    {{ $slot }}
</button>
