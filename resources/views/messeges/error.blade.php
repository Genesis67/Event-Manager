@if(session('error'))
<div 
    x-data="{ show: true }" 
    x-show="show" 
    x-transition:enter="transform ease-out duration-500 transition"
    x-transition:enter-start="-translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transform ease-in duration-500 transition"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="-translate-y-full opacity-0"
    x-init="setTimeout(() => show = false, 5000)" 
    class="fixed top-4 inset-x-0 z-50 flex justify-center"
>
    <div class="bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg max-w-md w-full text-center">
        {{ session('error') }}
    </div>
</div>
@endif
