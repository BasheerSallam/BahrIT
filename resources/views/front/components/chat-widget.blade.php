@php
    $locale = app()->getLocale();
    $title = \App\Models\Setting::get("chatbot_title_{$locale}", __('messages.chatbot_title'));
    $welcome = \App\Models\Setting::get("chatbot_welcome_{$locale}", __('messages.chatbot_welcome'));
@endphp

<div
    x-data="chatWidget(@json($welcome))"
    x-cloak
    class="fixed bottom-6 {{ direction() === 'rtl' ? 'right-24' : 'left-24' }} z-50"
>
    <button
        @click="toggle()"
        :class="open ? 'bg-red-500 hover:bg-red-600 rotate-45' : 'bg-primary-500 hover:bg-primary-600'"
        class="w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-white transition-all duration-300 hover:scale-110"
        :aria-label="open ? @json(__('messages.chatbot_close')) : @json(__('messages.chatbot_open'))"
    >
        <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="absolute bottom-16 {{ direction() === 'rtl' ? 'left-0' : 'right-0' }} w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden"
    >
        <div class="bg-gradient-to-r from-primary-500 to-primary-700 p-4 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm">{{ $title }}</h3>
                        <p class="text-xs text-white/70">@lang('messages.online')</p>
                    </div>
                </div>
                <button @click="open = false" class="text-white/70 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="h-80 overflow-y-auto p-4 space-y-3" x-ref="messagesContainer">
            <template x-for="(msg, i) in messages" :key="i">
                <div :class="msg.role === 'user' ? 'text-right' : 'text-left'">
                    <div
                        :class="msg.role === 'user'
                            ? 'bg-primary-500 text-white rounded-2xl rounded-tr-sm inline-block px-4 py-2 max-w-[85%] text-sm'
                            : 'bg-gray-100 text-gray-800 rounded-2xl rounded-tl-sm inline-block px-4 py-2 max-w-[85%] text-sm'"
                    >
                        <p class="whitespace-pre-wrap" x-text="msg.content"></p>
                    </div>
                </div>
            </template>
            <div x-show="loading" class="text-left">
                <div class="bg-gray-100 text-gray-500 rounded-2xl rounded-tl-sm inline-block px-4 py-3 text-sm">
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 p-3">
            <form @submit.prevent="sendMessage" class="flex gap-2">
                <input
                    type="text"
                    x-model="message"
                    x-ref="messageInput"
                    placeholder="{{ __('messages.chatbot_placeholder') }}"
                    class="flex-1 rounded-xl border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500"
                    :disabled="loading"
                >
                <button
                    type="submit"
                    :disabled="!message.trim() || loading"
                    :class="!message.trim() || loading ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary-600'"
                    class="bg-primary-500 text-white rounded-xl px-4 py-2 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m0 0l-7 7m7-7l7 7"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatWidget', (welcomeMessage) => ({
        open: false,
        messages: [
            { role: 'bot', content: welcomeMessage }
        ],
        message: '',
        loading: false,

        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() => {
                    this.scrollToBottom();
                    setTimeout(() => {
                        if (this.$refs.messageInput) this.$refs.messageInput.focus();
                    }, 300);
                });
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                if (container) container.scrollTop = container.scrollHeight;
            });
        },

        async sendMessage() {
            const msg = this.message.trim();
            if (!msg || this.loading) return;

            this.messages.push({ role: 'user', content: msg });
            this.message = '';
            this.loading = true;
            this.scrollToBottom();

            try {
                const response = await fetch('{{ route('chat.send') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message: msg }),
                });

                const data = await response.json();

                if (data.reply) {
                    this.messages.push({ role: 'bot', content: data.reply });
                } else {
                    this.messages.push({ role: 'bot', content: data.error || @json(__('messages.chatbot_error')) });
                }
            } catch (e) {
                this.messages.push({ role: 'bot', content: @json(__('messages.chatbot_error')) });
            }

            this.loading = false;
            this.scrollToBottom();
        }
    }));
});
</script>
@endpush
