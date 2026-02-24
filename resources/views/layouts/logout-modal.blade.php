<div id="logoutModal" tabindex="-1" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded shadow w-96">
        <h2 class="text-lg font-bold mb-4">Ready to Leave?</h2>
        <p class="mb-4">Select "Logout" below if you are ready to end your current session.</p>
        <div class="flex justify-end space-x-2">
            <button data-modal-toggle="logoutModal" class="px-4 py-2 border rounded">Cancel</button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Logout</button>
            </form>
        </div>
    </div>
</div>
