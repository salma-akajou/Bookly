<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rappel de retour de livre</title>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .wrapper {
            width: 100%;
            background-color: #F8FAFC;
            padding: 40px 20px;
            box-sizing: border-box;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 24px;
            border: 3px solid #F1F5F9;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .header {
            background-color: #FAFBF9;
            padding: 40px 40px 30px;
            border-bottom: 2px solid #F1F5F9;
            text-align: center;
        }
        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #0F172A;
            letter-spacing: -0.03em;
            margin: 0 0 10px 0;
        }
        .logo-dot {
            color: #B5C99A;
        }
        .badge {
            display: inline-block;
            background-color: #FFE4E6;
            color: #E11D48;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 6px 16px;
            border-radius: 99px;
            margin-top: 10px;
        }
        .content {
            padding: 40px;
        }
        .salutation {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            margin-top: 0;
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }
        .text {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin: 0 0 24px 0;
        }
        .book-card {
            background-color: #F8FAFC;
            border: 2px solid #F1F5F9;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
        }
        .book-cover {
            width: 48px;
            height: 72px;
            background-color: #E2E8F0;
            border-radius: 8px;
            margin-right: 18px;
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            line-height: 72px;
            font-size: 24px;
            border: 1px solid #CBD5E1;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            flex-shrink: 0;
        }
        .book-details {
            display: inline-block;
            vertical-align: middle;
        }
        .book-title {
            font-size: 15px;
            font-weight: 900;
            color: #0F172A;
            margin: 0 0 4px 0;
            line-height: 1.3;
        }
        .book-author {
            font-size: 12px;
            font-weight: 700;
            color: #64748B;
            margin: 0 0 6px 0;
        }
        .borrow-date {
            font-size: 11px;
            font-weight: 700;
            color: #94A3B8;
            margin: 0;
        }
        .date-highlight {
            color: #B5C99A;
            font-weight: 800;
        }
        .footer {
            background-color: #FAFBF9;
            padding: 30px 40px;
            border-top: 2px solid #F1F5F9;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: #94A3B8;
            line-height: 1.5;
        }
        .footer a {
            color: #B5C99A;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <div class="logo">Bookly<span class="logo-dot">.</span></div>
                <div class="badge">Retard de retour</div>
            </div>

            <!-- Content -->
            <div class="content">
                <p class="salutation">Bonjour {{ $borrowing->user->name }},</p>
                
                <p class="text">
                    Nous espérons que vous appréciez votre lecture. Notre système indique que la période d'emprunt maximale de 14 jours pour l'ouvrage ci-dessous est dépassée.
                </p>

                <!-- Book Card -->
                <div class="book-card">
                    <div class="book-cover">📖</div>
                    <div class="book-details">
                        <p class="book-title">{{ $borrowing->book->title }}</p>
                        <p class="book-author">par {{ $borrowing->book->author }}</p>
                        <p class="borrow-date">Emprunté le <span class="date-highlight">{{ $borrowing->borrowed_at->format('d/m/Y') }}</span></p>
                    </div>
                </div>

                <p class="text" style="margin-bottom: 0;">
                    Merci de bien vouloir retourner ce livre à la bibliothèque dès que possible afin de permettre aux autres lecteurs d'en profiter.
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                Ce message vous a été envoyé automatiquement par la bibliothèque <strong>Bookly</strong>.<br>
                Pour toute question, contactez-nous à <a href="mailto:support@bookly.com">support@bookly.com</a>.
            </div>
        </div>
    </div>
</body>
</html>
