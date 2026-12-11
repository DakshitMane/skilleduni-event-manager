{{--
    Reusable event form.

    Expected variables:
      - $action      : form submission URL
      - $method      : HTTP method ("POST" for create, "PUT" for update)
      - $submitLabel : label for the submit button
      - $types       : array of type => colour
      - $event       : (optional) existing Event model when editing
--}}
@php($event = $event ?? null)

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="rounded-lg bg-white p-6 shadow">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            {{-- Title --}}
            <div class="sm:col-span-2">
                <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" required maxlength="255"
                       value="{{ old('title', $event?->title) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Type --}}
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type <span class="text-red-500">*</span></label>
                <select id="type" name="type" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @foreach (array_keys($types) as $type)
                        <option value="{{ $type }}" @selected(old('type', $event?->type ?? 'event') === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Active toggle --}}
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $event?->is_active ?? true))
                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    Active
                </label>
            </div>

            {{-- Start date --}}
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Start date <span class="text-red-500">*</span></label>
                <input id="start_date" name="start_date" type="date" required
                       value="{{ old('start_date', $event?->start_date?->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('start_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- End date --}}
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">End date <span class="text-red-500">*</span></label>
                <input id="end_date" name="end_date" type="date" required
                       value="{{ old('end_date', $event?->end_date?->format('Y-m-d')) }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                @error('end_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div class="sm:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description', $event?->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('events.index') }}"
           class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Cancel
        </a>
        <button type="submit"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
            {{ $submitLabel }}
        </button>
    </div>
</form>
