<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* WIDGET CONTAINER */
.chat-widget-container {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
    font-family: 'Outfit', sans-serif;
    display: flex;
    flex-direction: column-reverse;
    align-items: flex-end;
    gap: 15px;
}

/* MAIN TOGGLE BUTTON */
.chat-toggle-btn {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #007bce 0%, #005c99 100%);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0, 123, 206, 0.4);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.chat-toggle-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 35px rgba(0, 123, 206, 0.5);
}

.chat-toggle-btn i {
    transition: transform 0.3s ease;
}

/* Rotate icon when active */
.chat-toggle-btn.active i {
    transform: rotate(135deg);
}

/* LINKS LIST */
.chat-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: none;
    /* Hidden by default */
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}

/* INDIVIDUAL LINK (PILL STYLE) */
.chat-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px 10px 15px;
    background: white;
    color: #333;
    text-decoration: none;
    border-radius: 50px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    opacity: 0;
    transform: translateY(20px) scale(0.8);
    white-space: nowrap;
}

/* Link Hover Effects */
.chat-link:hover {
    transform: translateX(-5px);
    /* Slide left slightly */
    color: white;
}

/* Brand Colors on Hover */
.chat-link.whatsapp:hover {
    background: #25D366;
}

.chat-link.messenger:hover {
    background: #0084FF;
}

.chat-link.instagram:hover {
    background: #E1306C;
}

.chat-link.phone:hover {
    background: #03E78B;
}

.chat-link.contact:hover {
    background: #1e272e;
}

/* Icons inside links */
.chat-link i {
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

.chat-link.whatsapp i {
    color: #25D366;
}

.chat-link.messenger i {
    color: #0084FF;
}

.chat-link.instagram i {
    color: #E1306C;
}

.chat-link.phone i {
    color: #03E78B;
}

.chat-link.contact i {
    color: #1e272e;
}

.chat-link:hover i {
    color: white;
}

/* ANIMATION CLASSES */
.chat-list.show {
    display: flex;
}

.chat-list.show .chat-link {
    animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

/* Stagger the animations */
.chat-list.show .chat-link:nth-child(5) {
    animation-delay: 0.05s;
}

.chat-list.show .chat-link:nth-child(4) {
    animation-delay: 0.1s;
}

.chat-list.show .chat-link:nth-child(3) {
    animation-delay: 0.15s;
}

.chat-list.show .chat-link:nth-child(2) {
    animation-delay: 0.2s;
}

.chat-list.show .chat-link:nth-child(1) {
    animation-delay: 0.25s;
}

@keyframes popIn {
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>

<div class="chat-widget-container">

    <button class="chat-toggle-btn" id="chatToggle" aria-label="Toggle Chat">
        <i class="fas fa-plus"></i>
    </button>

    <div class="chat-list" id="chatList">

        <a href="<?= Yii::$app->request->baseUrl ?>/site/contact-us" class="chat-link contact">
            <span>Contact Form</span>
            <i class="fas fa-envelope"></i>
        </a>

        <a href="tel:+27676765757" class="chat-link phone">
            <span>Call Us</span>
            <i class="fas fa-phone-alt"></i>
        </a>

        <a href="https://www.instagram.com/relevant_tech_sa" target="_blank" class="chat-link instagram">
            <span>Instagram</span>
            <i class="fab fa-instagram"></i>
        </a>

        <a href="https://m.me/RelevantTechnologiesOnline" target="_blank" class="chat-link messenger">
            <span>Messenger</span>
            <i class="fab fa-facebook-messenger"></i>
        </a>

        <a href="https://web.whatsapp.com/send?phone=27676765757" target="_blank" class="chat-link whatsapp">
            <span>WhatsApp</span>
            <i class="fab fa-whatsapp"></i>
        </a>

    </div>

</div>

<?php
$js = <<<JS
    $('#chatToggle').on('click', function() {
        var list = $('#chatList');
        var btn = $(this);
        
        if (list.hasClass('show')) {
            // Close
            list.removeClass('show');
            btn.removeClass('active');
            // Change icon back to comment/plus after delay
            setTimeout(function(){ 
                btn.html('<i class="fas fa-comment-dots"></i>');
            }, 200);
        } else {
            // Open
            list.addClass('show');
            btn.addClass('active');
            // Change icon to Times (X)
            btn.html('<i class="fas fa-times"></i>');
        }
    });
JS;
$this->registerJs($js);
?>