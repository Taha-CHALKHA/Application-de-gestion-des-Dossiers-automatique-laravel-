@extends('layouts.app')
@section('title', 'Bienvenue')
@section('content')
<style>
    body {
        background: linear-gradient(135deg, #cce7ff, #eaf6ff);
        font-family: 'Segoe UI', sans-serif;
        overflow-x: hidden;
    }

    .hero-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 90vh;
        animation: fadeSlideIn 1.5s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes fadeSlideIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(12px);
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,0.4);
        padding: 3rem 2.5rem;
        max-width: 560px;
        text-align: center;
        animation: zoomIn 1s ease-in-out;
    }

    @keyframes zoomIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .glass-card h1 {
        font-size: 2.6rem;
        font-weight: 800;
        color: #0057d9;
        margin-bottom: 1rem;
    }

    .typing-text {
        color: #0066cc;
        font-size: 1.1rem;
        font-weight: 600;
        height: 28px;
        margin-bottom: 1.5rem;
    }

    .glass-card p {
        font-size: 1.05rem;
        color: #333;
        margin-bottom: 2rem;
    }

    .btn-modern {
        border-radius: 30px;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 0.7rem 2rem;
        margin: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-modern-primary {
        background: linear-gradient(90deg, #0066ff, #00ccff);
        color: #fff;
        border: none;
    }

    .btn-modern-primary:hover {
        background: linear-gradient(90deg, #0044cc, #0099cc);
        transform: translateY(-2px);
    }

    .btn-modern-outline {
        background: transparent;
        color: #0070f3;
        border: 2px solid #0070f3;
    }

    .btn-modern-outline:hover {
        background: #eaf4ff;
        color: #005bb5;
        transform: translateY(-2px);
    }

    .icon-animated {
        width: 64px;
        margin-bottom: 1.2rem;
        animation: rotateIcon 5s linear infinite;
    }

    @keyframes rotateIcon {
        0% { transform: rotate(0); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 600px) {
        .glass-card {
            padding: 2rem 1rem;
        }
        .glass-card h1 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="hero-container">
    <div class="glass-card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="icon" class="icon-animated">
        <h1>Bienvenue sur la plateforme ONEE</h1>
        <div class="typing-text" id="typing-text"></div>
        <p>
            Accédez à nos services numériques et performants de l'Office National de l'Électricité et de l'Eau Potable – Branche Eau.<br>
            Connectez-vous ou créez un compte pour continuer.
        </p>
        <div>
            <a id="loginBtn" href="/login" class="btn btn-modern btn-modern-primary">Se connecter</a>
            <a id="registerBtn" href="/register" class="btn btn-modern btn-modern-outline">S'inscrire</a>
        </div>
    </div>
</div>

<script>
   const words = ["Gestion de l'eau", "Énergie durable", "Services numériques", "Infrastructure hydraulique", "Portail client ONEE"];

    let i = 0;
    let j = 0;
    let currentWord = '';
    let isDeleting = false;

    function type() {
        const typingText = document.getElementById('typing-text');

        if (i < words.length) {
            if (!isDeleting && j <= words[i].length) {
                currentWord = words[i].substring(0, j++);
            } else if (isDeleting && j > 0) {
                currentWord = words[i].substring(0, j--);
            }

            typingText.textContent = currentWord;

            if (j === words[i].length) isDeleting = true;
            if (j === 0 && isDeleting) {
                isDeleting = false;
                i = (i + 1) % words.length;
            }

            setTimeout(type, isDeleting ? 50 : 120);
        }
    }

    document.addEventListener("DOMContentLoaded", type);

// Redirection forcée si la navigation échoue
function forceRedirect(id, url) {
    document.getElementById(id).addEventListener('click', function(e) {
        setTimeout(function() {
            if (window.location.pathname === '/') {
                window.location.href = url;
            }
        }, 500);
    });
}
forceRedirect('loginBtn', '/login');
forceRedirect('registerBtn', '/register');
</script>
@endsection
