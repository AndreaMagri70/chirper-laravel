<x-layout>
    <x-slot:title>
        Welcome Home
    </x-slot:title>
    <div class="max-w-xl mx-auto">
    <h1 class="text-3xl font-bold mt-8">Latest Chirps</h1>
    <div class="card bg-base-100 shadow mt-8">
        <div class="card-body">
            <form method="POST" action="/chirps">
                @csrf
                <div class="form-control w-full">
                    <textarea name="message" placeholder="What's on your mind?" class="textarea textarea-bordered w-full"
                        rows="4" maxlength="255" required></textarea>
                </div>

                <div class="mt-4 flex items-center justify-end">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Chirp
                    </button>
                </div>
            </form>
        </div>
    </div>



    <div class="mt-8 space-y-4">
        
        @forelse ($chirps as $chirp)
            <x-chirp :chirp="$chirp" />
        @empty
            <p class="text-gray-500 mt-8">No chirps yet. Be the first to chirp!</p>
        @endforelse
    </div>
    </div>
</x-layout>
