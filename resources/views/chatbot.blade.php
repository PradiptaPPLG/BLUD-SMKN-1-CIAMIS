<!-- Chatbot Widget UI -->
<style>
    :root {
        --chatbot-primary: #0992C2;
        --chatbot-secondary: #067a9f;
        --chatbot-bg: #ffffff;
        --chatbot-text: #333333;
        --chatbot-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        --chatbot-font: 'Poppins', sans-serif;
    }

    /* Floating Widget Button */
    .chatbot-widget-btn {
        position: fixed;
        bottom: 90px;
        right: 20px;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background-color: transparent;
        box-shadow: var(--chatbot-shadow);
        cursor: grab;
        z-index: 9999;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #fff;
        overflow: hidden;
    }

    /* Responsive Widget Size */
    @media (max-width: 768px) {
        .chatbot-widget-btn {
            width: 56px;
            height: 56px;
            bottom: 15px;
            right: 15px;
        }
    }

    .chatbot-widget-btn:hover {
        transform: scale(1.05); /* Sedikit dikurangi agar drag lebih mulus */
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }
    
    .chatbot-widget-btn:active {
        cursor: grabbing;
    }

    .chatbot-widget-btn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Notification Badge */
    .chatbot-badge {
        position: absolute;
        top: 0;
        right: 0;
        width: 15px;
        height: 15px;
        background-color: #ff3b30;
        border-radius: 50%;
        border: 2px solid #fff;
        display: none; /* Shown dynamically */
    }

    /* Chat Window */
    .chatbot-window {
        position: fixed;
        bottom: 170px; /* Disesuaikan dengan naiknya widget */
        right: 20px;
        width: 350px;
        max-height: 500px;
        background-color: var(--chatbot-bg);
        border-radius: 16px;
        box-shadow: var(--chatbot-shadow);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        opacity: 0;
        transform: translateY(20px) scale(0.95);
        pointer-events: none;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .chatbot-window.active {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: all;
    }

    @media (max-width: 768px) {
        .chatbot-window {
            width: calc(100% - 30px);
            right: 15px;
            bottom: 150px;
            height: calc(100vh - 170px);
            max-height: 600px;
        }
    }

    /* Header */
    .chatbot-header {
        background-color: var(--chatbot-primary);
        color: white;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: var(--chatbot-font);
    }

    .chatbot-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chatbot-header-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.8);
        overflow: hidden;
        background-color: #fff;
    }

    .chatbot-header-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .chatbot-title {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        line-height: 1.2;
    }

    .chatbot-status {
        margin: 0;
        font-size: 12px;
        opacity: 0.8;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .chatbot-status::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #4cd964;
        border-radius: 50%;
    }

    .chatbot-close {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
    }

    .chatbot-close:hover {
        opacity: 1;
    }

    /* Body / Messages Area */
    .chatbot-body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
        background-color: #f7f9fc;
        font-family: var(--chatbot-font);
        scroll-behavior: smooth;
    }

    .chat-msg {
        max-width: 85%;
        padding: 12px 16px;
        border-radius: 16px;
        font-size: 14px;
        line-height: 1.4;
        word-wrap: break-word;
        animation: chatMsgFade 0.3s ease forwards;
    }

    @keyframes chatMsgFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-msg.bot {
        align-self: flex-start;
        background-color: #fff;
        color: var(--chatbot-text);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border-bottom-left-radius: 4px;
    }

    .chat-msg.user {
        align-self: flex-end;
        background-color: var(--chatbot-primary);
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    /* Typing Indicator */
    .chatbot-typing {
        display: none;
        align-self: flex-start;
        background-color: #fff;
        padding: 12px 16px;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .chatbot-typing.active {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .dot {
        width: 6px;
        height: 6px;
        background-color: #a0aec0;
        border-radius: 50%;
        animation: typingDot 1.4s infinite ease-in-out both;
    }
    .dot:nth-child(1) { animation-delay: -0.32s; }
    .dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes typingDot {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1); }
    }

    /* Footer / Input Area */
    .chatbot-footer {
        padding: 15px;
        background-color: #fff;
        border-top: 1px solid #edf2f7;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chatbot-input {
        flex: 1;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 10px 15px;
        font-size: 14px;
        font-family: var(--chatbot-font);
        outline: none;
        transition: border-color 0.2s;
    }
    
    .chatbot-input:focus {
        border-color: var(--chatbot-primary);
    }

    .chatbot-send {
        background-color: var(--chatbot-primary);
        color: #fff;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s, transform 0.2s;
        /* prevent double tap zoom on ios */
        touch-action: manipulation; 
    }

    .chatbot-send:hover {
        background-color: var(--chatbot-secondary);
        transform: scale(1.05);
    }

    .chatbot-send:disabled {
        background-color: #cbd5e0;
        cursor: not-allowed;
        transform: none;
    }
</style>

<!-- Widget Button -->
<div class="chatbot-widget-btn" id="chatbotWidgetBtn" aria-label="Open Chat Assistant">
    <div class="chatbot-badge" id="chatbotBadge"></div>
    <!-- Preload images to avoid flickering -->
    <link rel="preload" href="{{ asset('images/vanessa_idle_1.png') }}" as="image">
    <link rel="preload" href="{{ asset('images/vanessa_idle_2.png') }}" as="image">
    <!-- Main avatar image for the widget button -->
    <img src="{{ asset('images/vanessa_idle_1.png') }}" alt="Vanessa Assistant" id="chatbotAvatarBtn">
</div>

<!-- Chat Window -->
<div class="chatbot-window" id="chatbotWindow">
    <div class="chatbot-header">
        <div class="chatbot-header-info">
            <div class="chatbot-header-avatar">
                <!-- Avatar image inside chat header -->
                <img src="{{ asset('images/vanessa_idle_1.png') }}" alt="Vanessa" id="chatbotAvatarHeader">
            </div>
            <div>
                <h3 class="chatbot-title">Vanessa</h3>
                <p class="chatbot-status" id="chatbotStatus">Online</p>
            </div>
        </div>
        <button class="chatbot-close" id="chatbotCloseBtn" aria-label="Close Chat">&times;</button>
    </div>
    
    <div class="chatbot-body" id="chatbotBody">
        <div class="chat-msg bot">Halo! Saya Vanessa, asisten virtual BLUD SMKN 1 CIAMIS. Ada yang bisa saya bantu hari ini?</div>
        <!-- Typing indicator -->
        <div class="chatbot-typing" id="chatbotTyping">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    <div class="chatbot-footer">
        <input type="text" class="chatbot-input" id="chatbotInput" placeholder="Tulis pesan..." autocomplete="off">
        <button class="chatbot-send" id="chatbotSendBtn" aria-label="Send Message">
            <i class="fas fa-paper-plane" style="font-size: 14px; margin-left: -2px;"></i>
        </button>
    </div>
</div>

<!-- Chatbot Logic -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- State Machine & Variables ---
        const STATES = {
            IDLE: 'IDLE',
            LISTENING: 'LISTENING',
            PROCESSING: 'PROCESSING',
            RESPONDING: 'RESPONDING',
            ERROR: 'ERROR',
            OFFLINE: 'OFFLINE'
        };
        
        let currentState = STATES.IDLE;
        let isOpen = false;
        
        // DOM Elements
        const widgetBtn = document.getElementById('chatbotWidgetBtn');
        const chatWindow = document.getElementById('chatbotWindow');
        
        // Auto-detect and prevent overlap with WhatsApp floating button
        const whatsapp = document.querySelector('.whatsapp-float');
        if (whatsapp && !localStorage.getItem('vanessa_pos')) {
            widgetBtn.style.bottom = '100px'; 
            if (window.innerWidth <= 768) {
                chatWindow.style.bottom = '160px';
            } else {
                chatWindow.style.bottom = '170px';
            }
        }
        
        const closeBtn = document.getElementById('chatbotCloseBtn');
        const chatBody = document.getElementById('chatbotBody');
        const inputField = document.getElementById('chatbotInput');
        const sendBtn = document.getElementById('chatbotSendBtn');
        const typingIndicator = document.getElementById('chatbotTyping');
        const avatarBtn = document.getElementById('chatbotAvatarBtn');
        const avatarHeader = document.getElementById('chatbotAvatarHeader');
        
        // --- Photo Loop Animation (Blink) ---
        const frame1 = "{{ asset('images/vanessa_idle_1.png') }}";
        const frame2 = "{{ asset('images/vanessa_idle_2.png') }}";
        const frames = [frame1, frame2];
        let avatarIndex = 0;
        
        // Loop runs forever, switching expression every 1500ms
        setInterval(() => {
            avatarIndex = (avatarIndex + 1) % frames.length;
            const currentFrame = frames[avatarIndex];
            
            // Only update DOM if they are different to save CPU (browser caches image)
            if(avatarBtn.src !== currentFrame) {
                avatarBtn.src = currentFrame;
                avatarHeader.src = currentFrame;
            }
        }, 1500);

        // --- Interaction Logic ---
        
        // --- Drag Functionality ---
        let isDragging = false;
        let dragThreshold = 5;
        let startX, startY, initialX, initialY;
        
        // Restore position
        const savedPos = localStorage.getItem('vanessa_pos');
        if (savedPos) {
            const pos = JSON.parse(savedPos);
            widgetBtn.style.bottom = 'auto';
            widgetBtn.style.right = 'auto';
            widgetBtn.style.left = pos.left;
            widgetBtn.style.top = pos.top;
        }

        function dragStart(e) {
            if (e.target.closest('#chatbotBadge') || e.target.closest('button')) return;
            
            if (e.type === "touchstart") {
                initialX = e.touches[0].clientX;
                initialY = e.touches[0].clientY;
            } else {
                initialX = e.clientX;
                initialY = e.clientY;
            }
            
            const rect = widgetBtn.getBoundingClientRect();
            startX = rect.left;
            startY = rect.top;
            
            isDragging = false;
            widgetBtn.style.transition = 'none'; // Disable transition for smooth dragging
            
            document.addEventListener('mousemove', drag);
            document.addEventListener('touchmove', drag, {passive: false});
            document.addEventListener('mouseup', dragEnd);
            document.addEventListener('touchend', dragEnd);
        }

        function drag(e) {
            let currentX, currentY;
            if (e.type === "touchmove") {
                currentX = e.touches[0].clientX;
                currentY = e.touches[0].clientY;
            } else {
                currentX = e.clientX;
                currentY = e.clientY;
            }

            const dx = currentX - initialX;
            const dy = currentY - initialY;

            if (Math.abs(dx) > dragThreshold || Math.abs(dy) > dragThreshold) {
                isDragging = true;
                if(e.type === "touchmove") e.preventDefault();
                
                widgetBtn.style.bottom = 'auto';
                widgetBtn.style.right = 'auto';
                
                let newLeft = startX + dx;
                let newTop = startY + dy;
                
                // Bounds keeping
                const maxX = window.innerWidth - widgetBtn.offsetWidth;
                const maxY = window.innerHeight - widgetBtn.offsetHeight;
                newLeft = Math.max(0, Math.min(newLeft, maxX));
                newTop = Math.max(0, Math.min(newTop, maxY));

                widgetBtn.style.left = newLeft + 'px';
                widgetBtn.style.top = newTop + 'px';
                
                // Keep window near the button
                if (isOpen) {
                    if (newLeft > window.innerWidth / 2) {
                        chatWindow.style.right = (window.innerWidth - newLeft - widgetBtn.offsetWidth) + 'px';
                        chatWindow.style.left = 'auto';
                    } else {
                        chatWindow.style.left = newLeft + 'px';
                        chatWindow.style.right = 'auto';
                    }
                    if (newTop > window.innerHeight / 2) {
                        chatWindow.style.bottom = (window.innerHeight - newTop + 10) + 'px';
                        chatWindow.style.top = 'auto';
                    } else {
                        chatWindow.style.top = (newTop + widgetBtn.offsetHeight + 10) + 'px';
                        chatWindow.style.bottom = 'auto';
                    }
                }
            }
        }

        function dragEnd(e) {
            widgetBtn.style.transition = 'transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease';
            document.removeEventListener('mousemove', drag);
            document.removeEventListener('touchmove', drag);
            document.removeEventListener('mouseup', dragEnd);
            document.removeEventListener('touchend', dragEnd);
            
            if (isDragging) {
                localStorage.setItem('vanessa_pos', JSON.stringify({
                    left: widgetBtn.style.left,
                    top: widgetBtn.style.top
                }));
            }
        }

        widgetBtn.addEventListener('mousedown', dragStart);
        widgetBtn.addEventListener('touchstart', dragStart, {passive: true});

        // Toggle Chat Window
        widgetBtn.addEventListener('click', (e) => {
            if(isDragging) {
                e.preventDefault();
                // isDragging direset saat dragStart, jadi biarkan false setelah delay
                setTimeout(() => isDragging = false, 50);
                return;
            }
            if(!isOpen) openChat();
            else closeChat();
        });

        
        closeBtn.addEventListener('click', closeChat);
        
        function openChat() {
            isOpen = true;
            chatWindow.classList.add('active');
            inputField.focus();
        }
        
        function closeChat() {
            isOpen = false;
            chatWindow.classList.remove('active');
        }
        
        // Input handling
        inputField.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSend();
            }
            if (currentState === STATES.IDLE) {
                changeState(STATES.LISTENING);
            }
        });
        
        sendBtn.addEventListener('click', handleSend);
        
        function handleSend() {
            const message = inputField.value.trim();
            if (message === '' || currentState === STATES.PROCESSING) return;
            
            // 1. Add User Message
            appendMessage(message, 'user');
            inputField.value = '';
            inputField.disabled = true;
            sendBtn.disabled = true;
            
            // 2. State -> Processing
            changeState(STATES.PROCESSING);
            
            // 3. Send to API with max 3 retries
            sendToAPI(message, 3);
        }
        
        function appendMessage(text, sender) {
            const msgDiv = document.createElement('div');
            msgDiv.classList.add('chat-msg', sender);
            msgDiv.innerText = text; // Secure from XSS using innerText
            
            // Insert before typing indicator
            chatBody.insertBefore(msgDiv, typingIndicator);
            scrollToBottom();
        }
        
        function scrollToBottom() {
            chatBody.scrollTop = chatBody.scrollHeight;
        }
        
        function changeState(newState) {
            currentState = newState;
            
            if (newState === STATES.PROCESSING) {
                typingIndicator.classList.add('active');
                scrollToBottom();
            } else {
                typingIndicator.classList.remove('active');
            }
            
            if (newState === STATES.IDLE || newState === STATES.ERROR) {
                inputField.disabled = false;
                sendBtn.disabled = false;
                if(isOpen) inputField.focus();
            }
        }
        
        // --- API Integration ---
        async function sendToAPI(message, retriesLeft) {
            try {
                // Get CSRF token from page meta tag safely
                const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';
                
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: message })
                });
                
                if (!response.ok) throw new Error('API Error: ' + response.status);
                
                const data = await response.json();
                
                // Simulate slight delay for natural feel
                setTimeout(() => {
                    changeState(STATES.RESPONDING);
                    appendMessage(data.reply, 'bot');
                    changeState(STATES.IDLE);
                }, 600);
                
            } catch (error) {
                console.error("Chatbot Error:", error);
                
                if (retriesLeft > 0) {
                    console.warn(`Retrying... (${retriesLeft} attempts left)`);
                    setTimeout(() => sendToAPI(message, retriesLeft - 1), 1000);
                } else {
                    changeState(STATES.ERROR);
                    appendMessage("Maaf, terjadi gangguan. Silakan coba lagi.", 'bot');
                }
            }
        }
        
    });
</script>
