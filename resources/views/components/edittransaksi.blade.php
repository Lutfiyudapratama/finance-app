{{-- Form edit Transaksi --}}
<div class="mt-3">
    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">edit Transaksi</h3>
    <form action="#" method="POST">
        {{-- @csrf --}}
        <div class="mb-4">
            <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
            <input type="date" name="date" id="date" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis
                pengeluaran</label>
            <input type="text" name="description" id="description" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div class="mb-4">
            <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah</label>
            <input type="number" name="amount" id="amount" step="0.01" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        </div>


        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe</label>
            <select name="type" id="type" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-100">
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
            </select>
        </div>

        <div class="flex justify-end">
            <button type="button" onclick="closeEditModal()"
                class="mr-2 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500">Batal</button>
            <button type="button" onclick="closeEditModal()"
                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Simpan</button>
        </div>
    </form>
</div>
