import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';

function App() {
    return (
        <main className="flex min-h-screen items-center justify-center bg-slate-950 px-6 text-white">
            <section className="max-w-xl text-center">
                <p className="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-300">
                    Live quiz platform
                </p>
                <h1 className="mt-4 text-5xl font-bold tracking-tight">Jom Kuiz</h1>
                <p className="mt-4 text-lg text-slate-300">
                    Your private quiz workspace is ready for its first milestone.
                </p>
            </section>
        </main>
    );
}

createRoot(document.getElementById('app')).render(
    <StrictMode>
        <App />
    </StrictMode>,
);
