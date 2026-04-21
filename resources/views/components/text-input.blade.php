@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-md border border-slate-300 bg-white/95 px-3 py-2 text-slate-900 placeholder:text-slate-500 shadow-sm transition focus:border-fuchsia-500 focus:ring-2 focus:ring-fuchsia-500 focus:outline-none']) }}>
