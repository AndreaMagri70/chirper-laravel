<x-layout>
    <x-slot:title>
        Edit Chirp
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Edit Chirp</h1>
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/chirps/{{ $chirp->id }}">
                    @csrf
                    @method('PUT')

                    <div class="form-control w-full">
                        <label for="message" class="font-semibold">Message</label>
                        <textarea id="message" name="message" class="textarea textarea-bordered w-full @error('message') textarea-error @enderror"
                            rows="4" maxlength="255" required
                            @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message', $chirp->message) }}</textarea>

                        @error('message')
                            <p id="message-error" class="text-sm text-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4 flex items-center justify-end gap-2">
                        <a href="/" class="btn btn-ghost btn-sm">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
