@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">System Style Guide</h1>
        <p class="text-slate-500 mt-2">Documentation for design tokens and Light Theme components.</p>
    </div>

    <!-- Colors Section -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <h2 class="text-xl font-bold text-slate-800 mb-6">1. Design Tokens (Colors)</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="space-y-2">
                <div class="h-16 w-full rounded-lg bg-indigo-600 shadow-lg"></div>
                <p class="text-sm font-medium text-slate-700">Primary (Indigo 600)</p>
                <code class="text-xs text-slate-400">bg-indigo-600</code>
            </div>
            <div class="space-y-2">
                <div class="h-16 w-full rounded-lg bg-emerald-500 shadow-lg"></div>
                <p class="text-sm font-medium text-slate-700">Success (Emerald 500)</p>
                <code class="text-xs text-slate-400">bg-emerald-500</code>
            </div>
            <div class="space-y-2">
                <div class="h-16 w-full rounded-lg bg-white border border-slate-200 shadow-sm"></div>
                <p class="text-sm font-medium text-slate-700">Surface (White)</p>
                <code class="text-xs text-slate-400">bg-white border-slate-200</code>
            </div>
            <div class="space-y-2">
                <div class="h-16 w-full rounded-lg bg-slate-50 border border-slate-100"></div>
                <p class="text-sm font-medium text-slate-700">Background (Slate 50)</p>
                <code class="text-xs text-slate-400">bg-slate-50</code>
            </div>
        </div>
    </div>

    <!-- Components Section -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <h2 class="text-xl font-bold text-slate-800 mb-6">2. Core Components</h2>
        
        <div class="space-y-8">
            <!-- Buttons -->
            <div>
                <h3 class="text-lg font-medium text-slate-700 mb-4">Buttons</h3>
                <div class="flex flex-wrap gap-4">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 transition-all font-bold text-sm">Primary Action</button>
                    <button class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm shadow-sm">Secondary Action</button>
                     <button class="px-4 py-2 bg-rose-600 text-white rounded-xl hover:bg-rose-700 hover:shadow-lg hover:shadow-rose-500/30 transition-all font-bold text-sm">Danger Action</button>
                </div>
            </div>

            <!-- Typography -->
             <div>
                <h3 class="text-lg font-medium text-slate-700 mb-4">Typography</h3>
                <div class="space-y-4 p-6 bg-slate-50 rounded-xl border border-slate-100">
                    <h1 class="text-4xl font-bold text-slate-900">Heading 1 (text-4xl)</h1>
                    <h2 class="text-2xl font-bold text-slate-900">Heading 2 (text-2xl)</h2>
                    <h3 class="text-xl font-bold text-slate-800">Heading 3 (text-xl)</h3>
                    <p class="text-slate-500">Body text using Slate 500 for softer readability. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>

            <!-- Cards -->
            <div>
                <h3 class="text-lg font-medium text-slate-700 mb-4">Cards</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <h4 class="font-bold text-slate-800 mb-2">Standard Card</h4>
                        <p class="text-sm text-slate-500">The standard container for content in the new light theme system.</p>
                    </div>
                     <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-6">
                        <h4 class="font-bold text-slate-800 mb-2">Elevated Card</h4>
                        <p class="text-sm text-slate-500">Used for modals or emphasis. Has a larger shadow.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Logic Docs -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 border-l-4 border-l-indigo-500">
        <h2 class="text-xl font-bold text-slate-800 mb-4">3. Business Rules</h2>
        <ul class="list-disc list-inside space-y-2 text-sm text-slate-600">
            <li><strong>Vendor Status:</strong> Auto-suspended if rating falls below 2.0.</li>
            <li><strong>Project Transitions:</strong> Validates logical flow (e.g. Cannot jump from Planned to Completed).</li>
            <li><strong>Contract Approval:</strong> Level-based threshold (PM < 100jt, Head < 500jt, Director > 500jt).</li>
        </ul>
    </div>
</div>
@endsection
