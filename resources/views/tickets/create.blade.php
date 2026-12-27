<x-layout title="New ticket" :crumbs="['All tickets' => route('tickets.index')]">
    <div class="page-head"><h1>New ticket</h1></div>

    <form method="post" action="{{ route('tickets.store') }}">
        @csrf
        <x-panel title="Customer" description="Who is asking">
            <div class="columns">
                <x-field name="customer_name" label="Name">
                    <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" maxlength="120" required>
                </x-field>
                <x-field name="customer_email" label="Email (optional)">
                    <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" maxlength="190">
                </x-field>
            </div>
        </x-panel>

        <x-panel title="Message" description="What they need">
            <x-field name="subject" label="Subject">
                <input id="subject" name="subject" value="{{ old('subject') }}" maxlength="190" required>
            </x-field>
            <x-field name="body" label="Message">
                <textarea id="body" name="body" rows="6" maxlength="10000" required>{{ old('body') }}</textarea>
            </x-field>
            <div class="columns">
                <x-field name="channel" label="Channel">
                    <x-enum-select name="channel" :options="\App\Enums\TicketChannel::cases()" :selected="\App\Enums\TicketChannel::Email" />
                </x-field>
                <x-field name="priority" label="Priority">
                    <x-enum-select name="priority" :options="\App\Enums\TicketPriority::cases()" :selected="\App\Enums\TicketPriority::Normal" />
                </x-field>
            </div>
        </x-panel>

        <div class="actions">
            <button>Create ticket</button>
            <a class="clear" href="{{ route('tickets.index') }}">Cancel</a>
        </div>
    </form>
</x-layout>
