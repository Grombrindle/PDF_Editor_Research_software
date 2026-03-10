<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WubExtract | Academic PDF Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-[#f8fafc] text-slate-900 font-sans selection:bg-indigo-100">

    <nav class="p-8">
        <div class="max-w-7xl mx-auto flex justify-center">
            <div class="text-3xl font-black text-indigo-600 tracking-tighter flex items-center gap-2">
                <i class="fa-solid fa-layer-group"></i>
                WubExtract
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto mt-12 px-6">
        <div class="text-center space-y-6">
            <h1 class="text-6xl font-extrabold tracking-tight text-slate-900">
                Research, <span class="text-indigo-600">Simplified.</span>
            </h1>
            <p class="text-xl text-slate-500 max-w-xl mx-auto leading-relaxed">
                The specialized environment for researchers to highlight, edit, and extract data from complex PDF
                manuscripts.
            </p>

            <div class="pt-8">
                <a href="/admin"
                    class="inline-flex items-center gap-2 px-10 py-4 bg-indigo-600 text-white rounded-full font-bold text-lg shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
                    Enter Workspace <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

        <div class="mt-20 relative">
            <div
                class="absolute -inset-4 bg-gradient-to-tr from-indigo-100 to-slate-200 rounded-[2rem] blur-2xl opacity-50 -z-10">
            </div>

            <div class="bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden">
                <div class="bg-slate-50 border-b border-slate-200 px-6 py-3 flex items-center justify-between">
                    <div class="flex gap-4 items-center">
                        <i class="fa-solid fa-highlighter text-yellow-500"></i>
                        <i class="fa-solid fa-pen-nib text-slate-400"></i>
                        <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                    </div>
                    <div class="text-xs font-medium text-slate-400 uppercase tracking-widest">Reader Mode: Analysis
                    </div>
                </div>

                <div class="p-12 space-y-8">
                    <div class="h-8 bg-slate-100 rounded w-3/4"></div>
                    <div class="space-y-4">
                        <div class="h-4 bg-slate-50 rounded w-full"></div>
                        <div class="h-4 bg-slate-50 rounded w-full"></div>
                        <div class="relative">
                            <div class="absolute inset-y-0 -left-4 w-1 bg-indigo-500"></div>
                            <div class="h-4 bg-yellow-100 rounded w-11/12 border-b border-yellow-300">
                                <span class="text-[10px] text-yellow-700 font-bold ml-2">Researcher Note: Key
                                    Metric</span>
                            </div>
                        </div>
                        <div class="h-4 bg-slate-50 rounded w-5/6"></div>
                    </div>

                    <div class="mt-8 border rounded-lg p-4 bg-indigo-50/30 border-indigo-100">
                        <div class="flex justify-between items-center mb-4">
                            <div class="h-3 bg-indigo-200 rounded w-24"></div>
                            <div class="h-5 w-5 rounded-full bg-indigo-500 flex items-center justify-center">
                                <i class="fa-solid fa-check text-[10px] text-white"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="h-2 bg-indigo-100 rounded"></div>
                            <div class="h-2 bg-indigo-100 rounded"></div>
                            <div class="h-2 bg-indigo-100 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-32 pb-12 text-center text-slate-400 text-sm font-medium">
        &copy; {{ date('Y') }} WubExtract Systems. Built for researchers.
    </footer>

</body>

</html>