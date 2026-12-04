/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Support/**/*.php',
    ],
    theme: {
        extend: {
            // Couleurs pilotées par des variables CSS (modifiables depuis l'administration,
            // valeurs par défaut dans resources/css/app.css, voir app/Support/Theme.php).
            colors: {
                ink: Object.fromEntries(
                    [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950].map((n) => [n, `rgb(var(--c-ink-${n}) / <alpha-value>)`])
                ),
                paper: 'rgb(var(--c-paper) / <alpha-value>)',
                soft: 'rgb(var(--c-soft) / <alpha-value>)',
                line: 'rgb(var(--c-line) / <alpha-value>)',
                accent: {
                    DEFAULT: 'rgb(var(--c-accent) / <alpha-value>)',
                    soft: 'rgb(var(--c-accent-soft) / <alpha-value>)',
                    dark: 'rgb(var(--c-accent-dark) / <alpha-value>)',
                },
                accentHover: 'rgb(var(--c-accent-hover) / <alpha-value>)',
                whatsapp: '#1f8f4e',
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
                display: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            fontSize: {
                'display-xl': ['clamp(2.5rem, 5.5vw, 4.75rem)', { lineHeight: '1.04', letterSpacing: '-0.03em', fontWeight: '800' }],
                'display-lg': ['clamp(2.1rem, 4.2vw, 3.4rem)', { lineHeight: '1.08', letterSpacing: '-0.025em', fontWeight: '800' }],
                'display-md': ['clamp(1.65rem, 2.8vw, 2.3rem)', { lineHeight: '1.15', letterSpacing: '-0.02em', fontWeight: '700' }],
            },
            maxWidth: {
                prose: '68ch',
            },
            boxShadow: {
                soft: '0 1px 2px rgb(var(--c-ink-900) / 0.04), 0 8px 24px -12px rgb(var(--c-ink-900) / 0.12)',
                'soft-lg': '0 2px 4px rgb(var(--c-ink-900) / 0.04), 0 24px 48px -24px rgb(var(--c-ink-900) / 0.22)',
            },
            transitionTimingFunction: {
                'expo-out': 'cubic-bezier(0.16, 1, 0.3, 1)',
            },
            keyframes: {
                ticker: {
                    '0%': { transform: 'translateX(0)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(6px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-in': 'fadeIn .35s cubic-bezier(0.16, 1, 0.3, 1) both',
                ticker: 'ticker 40s linear infinite',
            },
        },
    },
    plugins: [],
};
