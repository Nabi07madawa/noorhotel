{{-- Chatbot widget flottant --}}
<div id="chat-widget" class="fixed bottom-6 right-6 z-50">

    {{-- Bouton toggle --}}
    <button id="chat-toggle"
        class="w-14 h-14 bg-amber-600 rounded-full shadow-lg flex items-center justify-center text-white text-2xl hover:bg-amber-700 transition">
        <i class="fas fa-comments" id="chat-icon"></i>
    </button>

    {{-- Fenêtre chat --}}
    <div id="chat-window"
        class="hidden absolute bottom-16 right-0 w-80 bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200">

        {{-- Header --}}
        <div class="bg-amber-600 text-white p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-robot text-lg"></i>
                </div>
                <div>
                    <div class="font-bold text-sm">Assistant NoorHotel</div>
                    <div class="text-xs text-amber-100">En ligne - Répond immédiatement</div>
                </div>
            </div>
        </div>

        {{-- Messages --}}
        <div id="chat-messages" class="h-72 overflow-y-auto p-4 flex flex-col gap-3 bg-gray-50">
            <div class="flex gap-2">
                <div class="w-7 h-7 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-amber-600 text-xs"></i>
                </div>
                <div class="bg-white text-gray-700 text-sm rounded-2xl rounded-tl-none px-4 py-2 shadow-sm max-w-xs">
                    Bonjour ! 👋 Je suis l'assistant de l'NoorHotel. Comment puis-je vous aider ?
                </div>
            </div>
            <div class="text-center text-xs text-gray-400">Questions fréquentes :</div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Prix des chambres ?', 'Disponibilités ?', 'Horaires check-in ?', 'Annulation ?', 'Services ?', 'Parking ?'] as $q)
                <button onclick="askQuestion('{{ $q }}')"
                    class="bg-amber-50 border border-amber-200 text-amber-700 text-xs px-3 py-1 rounded-full hover:bg-amber-100 transition">
                    {{ $q }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Input --}}
        <div class="p-3 border-t bg-white flex gap-2">
            <input id="chat-input" type="text" placeholder="Votre question..."
                class="flex-1 border rounded-xl px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500 outline-none"
                onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()"
                class="bg-amber-600 text-white w-9 h-9 rounded-xl flex items-center justify-center hover:bg-amber-700 transition">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </div>
    </div>
</div>

<script>
    const faq = {
        'prix': 'Nos chambres Standard débutent à 89€/nuit, Deluxe à 149€/nuit et nos Suites à partir de 299€/nuit. Tous nos tarifs incluent le petit-déjeuner.',
        'disponib': 'Vous pouvez vérifier les disponibilités directement sur notre page chambres. Sélectionnez vos dates d\'arrivée et de départ pour voir les chambres disponibles.',
        'check-in': 'Le check-in est possible à partir de 15h00. Le check-out est avant 12h00. Un départ tardif peut être arrangé sous réserve de disponibilité.',
        'annul': 'Annulation gratuite jusqu\'à 48h avant l\'arrivée. Au-delà, une nuit vous sera facturée. Contactez-nous pour toute situation particulière.',
        'service': 'Nous proposons : Piscine chauffée, Spa & massages, Restaurant gastronomique, Salle de sport, Parking gratuit, Navette aéroport et Conciergerie 24h/24.',
        'parking': 'Notre parking sécurisé est gratuit pour tous les clients de l\'hôtel. Il est disponible 24h/24 avec vidéosurveillance.',
        'petit.dej': 'Le petit-déjeuner buffet est inclus dans toutes nos chambres. Il est servi de 7h00 à 10h30 dans notre restaurant.',
        'animal': 'Les animaux de compagnie sont les bienvenus dans certaines de nos chambres (supplément de 25€/nuit). Merci de nous prévenir à la réservation.',
        'wifi': 'Le Wi-Fi haut débit est gratuit et disponible dans tout l\'hôtel, y compris dans les chambres, le restaurant et les espaces communs.',
        'spa': 'Notre Spa est ouvert de 9h à 21h. Les soins sont disponibles sur réservation. Les clients de l\'hôtel bénéficient d\'un accès gratuit à la piscine et au sauna.',
    };

    function getBotResponse(msg) {
        const m = msg.toLowerCase();
        for (const [key, response] of Object.entries(faq)) {
            if (m.includes(key.split('.')[0])) return response;
        }
        if (m.includes('bonjour') || m.includes('salut') || m.includes('hello')) {
            return 'Bonjour ! Bienvenue à l\'NoorHotel. Comment puis-je vous aider aujourd\'hui ?';
        }
        if (m.includes('merci')) {
            return 'Avec plaisir ! N\'hésitez pas si vous avez d\'autres questions. Nous espérons vous accueillir bientôt ! 😊';
        }
        return 'Merci pour votre question. Pour une assistance personnalisée, contactez-nous au +33 1 23 45 67 89 ou par email à contact@noorhotel.fr. Nous sommes disponibles 24h/24.';
    }

    function addMessage(text, isUser = false) {
        const container = document.getElementById('chat-messages');
        const div = document.createElement('div');
        div.className = 'flex gap-2 ' + (isUser ? 'justify-end' : '');
        div.innerHTML = isUser
            ? `<div class="bg-amber-600 text-white text-sm rounded-2xl rounded-tr-none px-4 py-2 shadow-sm max-w-xs">${text}</div>`
            : `<div class="w-7 h-7 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-robot text-amber-600 text-xs"></i>
               </div>
               <div class="bg-white text-gray-700 text-sm rounded-2xl rounded-tl-none px-4 py-2 shadow-sm max-w-xs">${text}</div>`;
        container.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    function sendMessage() {
        const input = document.getElementById('chat-input');
        const msg = input.value.trim();
        if (!msg) return;
        addMessage(msg, true);
        input.value = '';
        setTimeout(() => addMessage(getBotResponse(msg)), 600);
    }

    function askQuestion(q) {
        addMessage(q, true);
        setTimeout(() => addMessage(getBotResponse(q)), 600);
    }

    document.getElementById('chat-toggle').addEventListener('click', () => {
        const win = document.getElementById('chat-window');
        const icon = document.getElementById('chat-icon');
        win.classList.toggle('hidden');
        icon.className = win.classList.contains('hidden') ? 'fas fa-comments' : 'fas fa-times';
    });
</script>
