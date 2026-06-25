@extends('layouts.public')

@section('title', 'Contato | LaserCraft')

@section('content')
    <section class="relative py-16 md:py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute top-10 left-10 w-72 h-72 bg-amber-900 rounded-full mix-blend-multiply filter blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-72 h-72 bg-amber-800 rounded-full mix-blend-multiply filter blur-3xl"></div>
        </div>

        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 md:mb-12">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Fale <span class="text-amber-500">Conosco</span>
                </h1>
                <p class="text-gray-400 text-lg leading-relaxed max-w-2xl mx-auto">
                    Prefere solicitar um orçamento por e-mail em vez do WhatsApp? Preencha o formulário abaixo e nossa equipe retornará o mais breve possível.
                </p>
            </div>

            @if(session('contact_success'))
                <div class="mb-8 px-6 py-4 glass-effect border border-amber-500/40 rounded-xl" role="alert">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-gray-200">{{ session('contact_success') }}</p>
                    </div>
                </div>
            @endif

            <div class="glass-effect rounded-2xl p-6 sm:p-8 md:p-10">
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-300 mb-2">
                                Nome <span class="text-amber-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                required
                                class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth"
                                placeholder="Seu nome"
                            >
                            @error('first_name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-300 mb-2">
                                Sobrenome <span class="text-amber-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                required
                                class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth"
                                placeholder="Seu sobrenome"
                            >
                            @error('last_name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            E-mail <span class="text-amber-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth"
                            placeholder="seu@email.com"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">
                            Telefone
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth"
                            placeholder="(51) 99999-9999"
                        >
                        @error('phone')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-300 mb-2">
                            Assunto <span class="text-amber-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth"
                            placeholder="Assunto da mensagem"
                        >
                        @error('subject')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-2">
                            Descrição da solicitação <span class="text-amber-500">*</span>
                        </label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            required
                            class="w-full px-4 py-3 bg-black/50 border border-amber-600/30 rounded-lg text-gray-100 placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-smooth resize-y min-h-[160px]"
                            placeholder="Descreva sua solicitação, incluindo detalhes do projeto ou produto desejado..."
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
                        <p class="text-sm text-gray-500">
                            Campos com <span class="text-amber-500">*</span> são obrigatórios.
                        </p>
                        <button
                            type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-amber-600 to-amber-500 rounded-lg font-semibold text-black hover:shadow-lg hover:shadow-amber-500/50 transition-smooth"
                        >
                            Enviar Mensagem
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-sm text-gray-500 mt-8">
                Prefere atendimento imediato?
                <a href="https://wa.me/5551985450905" target="_blank" class="text-amber-500 hover:text-amber-400 transition-smooth font-medium">
                    Fale conosco pelo WhatsApp
                </a>
            </p>
        </div>
    </section>
@endsection
