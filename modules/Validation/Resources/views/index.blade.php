{{--
    Validation demo: a registration form validated by RegisterForEventRequest.
    After a failed POST, Laravel redirects back here with:
      $errors  — a MessageBag (shared with every view by the web middleware group)
      old()    — the previous input, so the user doesn't retype everything
--}}
{{-- Not __('Validation'): that key matches lang/en/validation.php and returns the whole array. --}}
<x-demo-page title="Validation" :description="config('modules.modules.validation.description')">
    @session('validated')
        <flux:callout variant="success" icon="check-circle">
            <flux:callout.heading>{{ __('Valid! This is what $request->validated() returned (password removed):') }}</flux:callout.heading>
            <flux:callout.text>
                <pre class="mt-2 overflow-x-auto text-xs" data-test="validated">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </flux:callout.text>
        </flux:callout>
    @endsession

    {{-- 📘 CONCEPT: Error summary — $errors->any() / $errors->all() for a list at the top. --}}
    @if ($errors->any())
        <flux:callout variant="danger" icon="x-circle">
            <flux:callout.heading>{{ trans_choice('{1} There is :count problem with your input.|[2,*] There are :count problems with your input.', $errors->count(), ['count' => $errors->count()]) }}</flux:callout.heading>
            <flux:callout.text>
                <ul class="list-inside list-disc" data-test="error-summary">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </flux:callout.text>
        </flux:callout>
    @endif

    {{-- novalidate turns off the browser's own checks, so you can see the SERVER validation. --}}
    <form method="POST" action="{{ route('demo.validation.store') }}" class="grid max-w-3xl gap-6 md:grid-cols-2" novalidate>
        @csrf

        {{-- 📘 CONCEPT: Per-field errors — <flux:input name="..."> shows $errors->first('name') under
             the field by itself. old('name') refills it after the redirect. --}}
        <flux:input name="name" :label="__('Name')" :value="old('name')" />
        <flux:input name="email" type="email" :label="__('Email')" :value="old('email')" :description="__('Must not belong to an existing user (unique rule).')" />
        <flux:input name="phone" :label="__('Mobile number')" :value="old('phone')" placeholder="017 1234 5678" :description="__('Custom rule. Spaces and dashes are removed first.')" />
        <flux:input name="age" type="number" :label="__('Age')" :value="old('age')" />

        <flux:select name="ticket_type" :label="__('Ticket type')" :description="__('VIP requires age 21+ (after() hook).')">
            <flux:select.option value="">{{ __('Choose…') }}</flux:select.option>
            @foreach ($ticketTypes as $type)
                <flux:select.option :value="$type" :selected="old('ticket_type') === $type">{{ ucfirst($type) }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input name="student_id" :label="__('Student ID')" :value="old('student_id')" :description="__('Required only for a student ticket.')" />
        <flux:input name="event_date" type="date" :label="__('Event date')" :value="old('event_date')" />
        <flux:input name="coupon" :label="__('Coupon (optional)')" :value="old('coupon')" :description="__('Closure rule: only LARAVEL13 is valid.')" />

        <div class="md:col-span-2">
            <flux:text class="mb-2 text-sm font-medium">{{ __('Topics (up to 3)') }}</flux:text>
            <div class="flex flex-wrap gap-4">
                @foreach (['livewire', 'eloquent', 'queues', 'testing'] as $topic)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="topics[]" value="{{ $topic }}" @checked(in_array($topic, old('topics', []), true))>
                        {{ ucfirst($topic) }}
                    </label>
                @endforeach
            </div>
            {{-- Array errors are stored per item (topics.0, topics.1 …); topics.* collects them. --}}
            <flux:error name="topics" />
            <flux:error name="topics.*" />
        </div>

        <flux:input name="password" type="password" :label="__('Password')" :description="__('8+ characters, letters and numbers.')" />
        <flux:input name="password_confirmation" type="password" :label="__('Confirm password')" />

        <div class="md:col-span-2">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="terms" value="1" @checked(old('terms'))>
                {{ __('I accept the terms') }}
            </label>
            {{-- 📘 CONCEPT: @error — the manual way: runs its body when the field has an error,
                 with the first message in $message. --}}
            @error('terms')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400" data-test="terms-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <flux:button type="submit" variant="primary">{{ __('Register') }}</flux:button>
        </div>
    </form>
</x-demo-page>
