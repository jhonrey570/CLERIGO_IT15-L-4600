<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Ebolt') }} - Dashboard</title>
    
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --sky-start: #b8ddf5;
            --sky-mid: #cceafa;
            --sky-end: #eef8ff;
            --card-bg: rgba(255, 255, 255, 0.78);
            --card-border: rgba(255, 255, 255, 0.88);
            --input-bg: rgba(242, 249, 254, 0.75);
            --input-border: rgba(170, 210, 232, 0.65);
            --input-focus-border: #4aa0cc;
            --input-focus-shadow: rgba(74, 160, 204, 0.13);
            --text-dark: #0c1c2c;
            --text-muted: #6a8fa8;
            --text-icon: #90b8cc;
            --btn-dark-from: #1a2c3d;
            --btn-dark-to: #0f1f2e;
            --link-color: #1a6aaa;
            --divider: rgba(170, 210, 232, 0.5);
        }

        html, body {
            min-height: 100vh;
            font-family: 'DM Sans', system-ui, sans-serif;
            background: linear-gradient(160deg, var(--sky-start) 0%, var(--sky-mid) 25%, #dff2fc 50%, var(--sky-end) 70%, #d8eef8 100%);
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            margin: 0;
            padding: 20px;
        }

        .sky-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .logo {
            position: fixed;
            top: 22px;
            left: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 20;
            text-decoration: none;
        }

        .logo-mark {
            width: 30px;
            height: 30px;
            background: white;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.10);
            font-weight: 800;
            font-size: 14px;
            color: #0f2030;
        }

        .logo-name {
            font-weight: 700;
            font-size: 15px;
            color: #0f2030;
            letter-spacing: -0.2px;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 22px;
            box-shadow: 0 8px 48px rgba(80, 140, 190, 0.16),
                        0 2px 12px rgba(80, 140, 190, 0.10),
                        inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid var(--card-border);
            padding: 44px 38px 36px;
            width: 100%;
            max-width: 800px;
            position: relative;
            z-index: 10;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--divider);
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-email {
            font-size: 14px;
            color: var(--text-muted);
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--btn-dark-from) 0%, var(--btn-dark-to) 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #243545 0%, #162230 100%);
            transform: translateY(-1px);
        }

        .posts-title {
            font-size: 21px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .post-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            border: 1px solid var(--card-border);
        }

        .post-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .post-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .post-content {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: var(--text-icon);
            padding-top: 10px;
            border-top: 1px solid var(--divider);
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .empty-posts {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .card {
                padding: 24px;
            }
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            .posts-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <svg class="sky-bg" viewBox="0 0 1400 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <g opacity="0.60">
            <ellipse cx="1150" cy="110" rx="240" ry="75" fill="white"/>
            <ellipse cx="1020" cy="125" rx="160" ry="68" fill="white"/>
            <ellipse cx="1260" cy="130" rx="140" ry="58" fill="white"/>
            <ellipse cx="1100" cy="152" rx="200" ry="50" fill="white"/>
        </g>
        <g opacity="0.42">
            <ellipse cx="1300" cy="350" rx="140" ry="48" fill="white"/>
            <ellipse cx="1200" cy="362" rx="100" ry="42" fill="white"/>
            <ellipse cx="1390" cy="368" rx="110" ry="38" fill="white"/>
        </g>
        <g opacity="0.50">
            <ellipse cx="80" cy="750" rx="180" ry="60" fill="white"/>
            <ellipse cx="-20" cy="768" rx="130" ry="52" fill="white"/>
            <ellipse cx="200" cy="775" rx="120" ry="46" fill="white"/>
        </g>
        <g opacity="0.36">
            <ellipse cx="160" cy="180" rx="150" ry="50" fill="white"/>
            <ellipse cx="60" cy="195" rx="100" ry="44" fill="white"/>
            <ellipse cx="255" cy="200" rx="90" ry="38" fill="white"/>
        </g>
        <g opacity="0.10" transform="translate(1050,55) rotate(-8)">
            <polygon points="0,6 48,0 60,6 48,12" fill="#5a9ec8"/>
            <polygon points="18,6 30,-8 36,-6 26,6" fill="#5a9ec8"/>
            <polygon points="24,6 34,20 30,21 22,6" fill="#5a9ec8"/>
        </g>
        <ellipse cx="700" cy="920" rx="950" ry="210" fill="white" opacity="0.18"/>
    </svg>

   
    <a href="/" class="logo">
        <div class="logo-mark">E</div>
        <span class="logo-name">Ebolt</span>
    </a>

    <div class="card">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user-info">
                @auth
                    <span class="user-email">{{ Auth::user()->email }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                @endauth
            </div>
        </div>

        <h2 class="posts-title">📝 Recent Posts</h2>

        @if(isset($posts) && count($posts) > 0)
            <div class="posts-grid">
                @foreach($posts as $post)
                    <div class="post-card">
                        <h3 class="post-title">{{ $post->title }}</h3>
                        <p class="post-content">{{ Str::limit($post->content, 100) }}</p>
                        <div class="post-meta">
                            <span class="post-author">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                {{ $post->user->name ?? 'Anonymous' }}
                            </span>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-posts">
                <p>No posts available.</p>
                <p style="font-size: 13px; margin-top: 10px;">Check back later for updates!</p>
            </div>
        @endif
    </div>

</body>
</html>