<div class="space-y-4">
    @foreach ($stats as $stat)
        <div class="bg-white p-4 shadow rounded-lg">
            <div class="text-2xl font-semibold">{{ $stat->label }}</div>
            <div class="text-xl text-gray-500">{{ $stat->value }}</div>
        </div>
    @endforeach
</div>

<div class="mt-6">
    <!-- Tombol Logout -->
    {{ $this->getActions()[0]->toHtml() }}  <!-- Menampilkan tombol logout -->
</div>
