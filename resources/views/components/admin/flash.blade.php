@if(session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-200" role="status">
        {{ session('success') }}
    </div>
@endif

@if(session('temp_password'))
    @php($tp = session('temp_password'))
    <div class="mb-6 rounded-xl border-l-4 border-[var(--phr-accent)] bg-amber-50 p-4 text-sm text-amber-950 dark:bg-amber-950/40 dark:text-amber-200" role="alert">
        Temporary password generated for <strong>{{ $tp['user'] }}</strong>:
        <code class="ml-1 rounded bg-white px-2 py-0.5 font-mono font-bold text-[var(--phr-primary)] dark:bg-slate-900">{{ $tp['password'] }}</code>
        — Share this securely and instruct them to change it.
    </div>
@endif

@if(session('generated_pin'))
    @php($gp = session('generated_pin'))
    <div class="mb-6 rounded-xl border-l-4 border-emerald-500 bg-emerald-50 p-4 text-sm text-emerald-950 dark:bg-emerald-950/40 dark:text-emerald-200" role="alert">
        Agent Login PIN generated for <strong>{{ $gp['user'] }}</strong>:
        <code class="ml-1 rounded bg-white px-2 py-0.5 font-mono text-base font-bold text-[var(--phr-primary)] dark:bg-slate-900">{{ $gp['pin'] }}</code>
        — Share this PIN securely with the agent to sign in with their email or phone.
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-200" role="alert">
        <p class="font-semibold mb-1">Please fix the following errors:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
