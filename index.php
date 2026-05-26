<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&family=Rubik&display=swap"
        rel="stylesheet">
    <link href="<?php echo esc_url(get_stylesheet_uri()); ?>" rel="stylesheet" />
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-gray-50 text-gray-900'); ?>>

    <!-- Header -->
    <header class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <h1 class="text-2xl font-extrabold text-cred tracking-tighter italic">EXEMPLO<span
                    class="text-green-600">CRED</span></h1>
            <a href="https://wa.me"
                class="bg-green-600 text-white px-5 py-2 rounded-full font-bold text-sm hover:bg-green-700 transition shadow-lg">FALAR
                COM CONSULTOR</a>
        </div>
    </header>

    <!-- Hero com Foco em Confiança -->
    <section class="relative bg-cred pt-16 pb-24 overflow-hidden">
        <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-3/5 text-white text-center lg:text-left">
                <span
                    class="inline-block bg-green-600/20 text-green-400 px-4 py-1 rounded-full text-sm font-bold mb-6 border border-green-600/30">✓
                    Taxas a partir de 1.39% a.m.</span>
                <h2 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight">
                    O crédito que você precisa para <span class="text-green-500 text-italic text-glow">acelerar seus
                        projetos.</span>
                </h2>
                <p class="text-lg md:text-xl mb-8 text-gray-300 max-w-2xl">
                    Liberação em até 24h para negativados, autônomos e aposentados. Dinheiro direto na conta via PIX.
                </p>
                <div class="flex flex-wrap justify-center lg:justify-start gap-6 text-sm text-gray-400 font-medium">
                    <span>⚡ Liberação via PIX</span>
                    <span>🔒 100% Online e Seguro</span>
                    <span>📈 Melhores Taxas</span>
                </div>
            </div>

            <!-- Card de Lead -->
            <div class="lg:w-2/5 w-full max-w-md">
                <div class="bg-white p-8 rounded-3xl shadow-2xl border-t-4 border-green-500">
                    <h3 class="text-2xl font-bold mb-2 text-center">Simule agora</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center">Resposta imediata pelo WhatsApp.</p>
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase">Qual valor você precisa?</label>
                            <input type="text" placeholder="Ex: R$ 5.000,00"
                                class="w-full p-4 bg-gray-50 border rounded-xl focus:ring-2 focus:ring-green-500 outline-none transition">
                        </div>
                        <a href="https://wa.me"
                            class="block w-full bg-green-600 text-white text-center py-4 rounded-xl font-extrabold text-lg shadow-xl hover:bg-green-700 hover:-translate-y-1 transition-all">
                            QUERO MEU EMPRÉSTIMO
                        </a>
                        <p class="text-[10px] text-gray-400 text-center uppercase tracking-widest leading-tight">
                            Aprovação sujeita a análise. Sem taxas antecipadas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prova Social -->
    <div class="bg-white py-8 border-b">
        <div class="container mx-auto px-4 flex flex-wrap justify-around gap-8 text-center">
            <div>
                <p class="text-3xl font-black text-cred">+15k</p>
                <p class="text-xs text-gray-500 uppercase font-bold">Clientes Atendidos</p>
            </div>
            <div>
                <p class="text-3xl font-black text-cred">R$ 20M</p>
                <p class="text-xs text-gray-500 uppercase font-bold">Em Crédito Liberado</p>
            </div>
            <div>
                <p class="text-3xl font-black text-cred">4.9/5</p>
                <p class="text-xs text-gray-500 uppercase font-bold">Avaliação no Google</p>
            </div>
        </div>
    </div>

    <!-- Passos Simples -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 text-center mb-12">
            <h3 class="text-3xl font-bold mb-4">Como funciona?</h3>
            <p class="text-gray-600">É mais simples do que você imagina.</p>
        </div>
        <div class="container mx-auto px-4 grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center border-2 border-green-900 relative">
                <div
                    class="w-12 h-12 bg-green-900 text-white rounded-full flex items-center justify-center mx-auto  mb-4 font-black text-xl">
                    1</div>
                <h4 class="font-bold mb-2 text-lg">Simulação</h4>
                <p class="text-sm text-gray-500">Você nos informa o valor que precisa via WhatsApp.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center border-2 border-green-500 relative">
                <div
                    class="w-12 h-12 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-black text-xl italic">
                    2</div>
                <h4 class="font-bold mb-2 text-lg">Análise</h4>
                <p class="text-sm text-gray-500">Nossa equipe encontra a melhor taxa para seu perfil.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center border-2 border-green-900 relative">
                <div
                    class="w-12 h-12 bg-green-900 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-black text-xl font-bold">
                    3</div>
                <h4 class="font-bold mb-2 text-lg">Dinheiro na Mão</h4>
                <p class="text-sm text-gray-500">Após aprovado, o dinheiro cai na conta no mesmo dia.</p>
            </div>
        </div>
    </section>

    <!-- FAQ - Matando Objeções -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h3 class="text-3xl font-bold text-center mb-12 italic">Dúvidas Frequentes</h3>
            <div class="space-y-6">
                <div class="p-6 bg-gray-50 rounded-xl border-l-4 border-green-950">
                    <h4 class="font-bold mb-2">Preciso pagar algo antecipado?</h4>
                    <p class="text-sm text-gray-600">NUNCA! A Exemplo Cred não solicita nenhum tipo de depósito ou taxa
                        antecipada para liberação de crédito. Isso é crime.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl border-l-4 border-green-500">
                    <h4 class="font-bold mb-2">Quanto tempo demora para cair o dinheiro?</h4>
                    <p class="text-sm text-gray-600">Trabalhamos com agilidade total. Após a aprovação e assinatura
                        digital, o valor costuma estar disponível entre 2 a 24 horas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-cred text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <div class="flex justify-center mb-8">
                <div class="p-4 border border-gray-700 rounded-xl">
                    <p class="text-sm text-gray-400">Atendimento humanizado via WhatsApp</p>
                    <p class="text-xl font-bold">Segunda a Sexta: 08h às 18h</p>
                </div>
            </div>
            <p class="text-[10px] text-gray-500 max-w-2xl mx-auto leading-relaxed uppercase tracking-widest">
                EXEMPLO CRED - INTERMEDIAÇÃO DE NEGÓCIOS LTDA. CNPJ: 00.000.000/0001-00.
                NÃO SOMOS UMA INSTITUIÇÃO FINANCEIRA. SOMOS UM CORRESPONDENTE BANCÁRIO.
            </p>
        </div>
    </footer>

    <!-- Botão WhatsApp Flutuante com Pulsar -->
    <a href="https://wa.me"
        class="fixed bottom-6 right-6 bg-[#25d366] text-white p-4 rounded-full shadow-2xl z-50 hover:scale-110 transition-transform animate-bounce">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
            <path
                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z">
            </path>
        </svg>
    </a>

    <?php wp_footer(); ?>
</body>

</html>
