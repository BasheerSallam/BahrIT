@extends('admin.layouts.app')

@section('title', __('messages.dashboard_media'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_media')</h1>
    <div class="flex items-center gap-2">
        <button @click="$refs.newDirInput.showModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">@lang('messages.new_directory')</button>
        <button @click="$refs.uploadInput.click()" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.upload')</button>
    </div>
</div>

<dialog x-ref="newDirInput" class="rounded-lg shadow-xl border-0 p-6 w-full max-w-md">
    <form method="POST" action="{{ route('admin.media.directory') }}">
        @csrf
        <h3 class="text-lg font-semibold mb-4">@lang('messages.new_directory')</h3>
        <input type="hidden" name="directory" value="{{ $directory }}">
        <input type="text" name="name" required maxlength="100" pattern="[a-zA-Z0-9_-]+" placeholder="@lang('messages.directory_name')" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm mb-4">
        <div class="flex justify-end gap-2">
            <button type="button" @click="$refs.newDirInput.close()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">@lang('messages.cancel')</button>
            <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md text-sm">@lang('messages.create')</button>
        </div>
    </form>
</dialog>

<form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="hidden">
    @csrf
    <input type="hidden" name="directory" value="{{ $directory }}">
    <input type="file" name="files[]" x-ref="uploadInput" multiple accept="image/*,.pdf,.doc,.docx,.zip" @change="$el.closest('form').submit()">
</form>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded-md text-sm">{{ session('success') }}</div>
@endif

{{-- Breadcrumb --}}
<div class="mb-4 flex items-center gap-2 text-sm">
    <a href="{{ route('admin.media.index') }}" class="text-secondary-500 hover:text-secondary-700">@lang('messages.dashboard_media')</a>
    @if($directory)
        @php $parts = explode('/', $directory); $acc = ''; @endphp
        <span class="text-gray-400">/</span>
        @foreach($parts as $i => $part)
            @php $acc = $acc ? $acc . '/' . $part : $part; @endphp
            <a href="{{ route('admin.media.index', ['dir' => $acc]) }}" class="text-secondary-500 hover:text-secondary-700">{{ $part }}</a>
            @if(!$loop->last)<span class="text-gray-400">/</span>@endif
        @endforeach
    @endif
</div>

{{-- Directories --}}
@if($directories->isNotEmpty())
    <div class="mb-6">
        <h3 class="text-xs font-medium text-gray-500 uppercase mb-3">@lang('messages.directories')</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($directories as $dir)
                <a href="{{ route('admin.media.index', ['dir' => $dir['path']]) }}" class="bg-white rounded-lg border border-gray-200 p-4 text-center hover:shadow-md transition-shadow group">
                    <svg class="w-10 h-10 mx-auto text-yellow-500 mb-2" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"/></svg>
                    <p class="text-xs text-gray-700 truncate">{{ $dir['name'] }}</p>
                    <p class="text-xs text-gray-400">{{ $dir['count'] }} @lang('messages.files')</p>
                    <form method="POST" action="{{ route('admin.media.delete') }}" class="hidden group-hover:block absolute top-1 right-1" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                        @csrf
                        <input type="hidden" name="path" value="{{ $dir['path'] }}">
                        <button type="submit" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        </button>
                    </form>
                </a>
            @endforeach
        </div>
    </div>
@endif

{{-- Files --}}
@if($files->isNotEmpty())
    <div>
        <h3 class="text-xs font-medium text-gray-500 uppercase mb-3">@lang('messages.files') ({{ $files->count() }})</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($files as $file)
                <div class="bg-white rounded-lg border border-gray-200 p-3 text-center hover:shadow-md transition-shadow relative group">
                    @if($file['is_image'])
                        <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full h-24 object-cover rounded mb-2" loading="lazy">
                    @else
                        <div class="w-full h-24 flex items-center justify-center bg-gray-50 rounded mb-2">
                            <svg class="w-10 h-10 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                        </div>
                    @endif
                    <p class="text-xs text-gray-700 truncate" title="{{ $file['name'] }}">{{ $file['name'] }}</p>
                    <p class="text-xs text-gray-400">{{ number_format($file['size'] / 1024, 1) }} KB</p>
                    <div class="absolute top-1 right-1 hidden group-hover:flex gap-1">
                        <button onclick="copyUrl('{{ $file['url'] }}')" class="bg-white rounded p-1 shadow text-gray-600 hover:text-primary-500" title="@lang('messages.copy_url')">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.media.delete') }}" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                            @csrf
                            <input type="hidden" name="path" value="{{ $file['path'] }}">
                            <button type="submit" class="bg-white rounded p-1 shadow text-red-500 hover:text-red-700" title="@lang('messages.delete')">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if($files->isEmpty() && $directories->isEmpty())
    <div class="text-center py-12 text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <p class="text-sm">@lang('messages.media_empty')</p>
    </div>
@endif

<script>
function copyUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg text-sm shadow-lg z-50';
        toast.textContent = '@lang('messages.url_copied')';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    });
}
</script>
@endsection
