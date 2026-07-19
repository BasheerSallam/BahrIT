@extends('admin.layouts.app')

@section('title', __('messages.dashboard_comments'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_comments')</h1>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-right">@lang('messages.date')</th>
                <th class="px-4 py-3 text-right">@lang('messages.contact_name')</th>
                <th class="px-4 py-3 text-right">@lang('messages.comment_on')</th>
                <th class="px-4 py-3 text-right">@lang('messages.comment_body')</th>
                <th class="px-4 py-3 text-right">@lang('messages.status')</th>
                <th class="px-4 py-3 text-right">@lang('messages.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $comment->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">{{ $comment->name }}<br><span class="text-xs text-gray-400">{{ $comment->email }}</span></td>
                    <td class="px-4 py-3">
                        @if($comment->post)
                        <a href="{{ route('blog.show', ['slug' => $comment->post->slug, 'lang' => 'ar']) }}" target="_blank" class="text-secondary-500 hover:text-secondary-700 text-xs">
                            {{ Str::limit($comment->post->title, 40) }}
                        </a>
                        @else
                            <span class="text-xs text-gray-400">[{{ __('messages.item_deleted') }}]</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 max-w-xs truncate">{{ $comment->body }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full {{ $comment->is_approved ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $comment->is_approved ? __('messages.approved') : __('messages.pending') }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                            @if(!$comment->is_approved)
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-500 hover:text-green-700 text-sm">@lang('messages.approve')</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('@lang('messages.confirm_delete')')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">@lang('messages.delete')</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">@lang('messages.no_data')</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $comments->links() }}
</div>
@endsection
