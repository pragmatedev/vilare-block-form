<div
    {{
        $attributes->class(['block-form'])->merge([
            'x-data' => 'block_form',
            'x-bind:class' => '{ "-loading": loading }',
            'data-config' => wp_json_encode([
                'action' => $action,
                'fields' => $fields,
                'notice' => $notice,
                'success' => $success,
            ]),
        ])
    }}
>
    <form
        class="block-form__form"
        action="{{ admin_url('admin-post.php') }}"
        method="POST"
        x-ref="form"
        x-on:submit.prevent="submit"
    >
        @foreach ($fields as $field)
            <fieldset
                @class([
                    "block-form__fieldset -$field[type]",
                    '-required' => ! empty($field['required']),
                ])
            >
                @if (! empty($field['label']))
                    <label
                        class="block-form__label"
                        for="{{ $field['id'] }}"
                    >
                        {{ $field['label'] }}
                    </label>
                @endif

                <p
                    class="block-form__error"
                    role="alert"
                    aria-live="polite"
                    x-show="hasError('{{ $field['id'] }}')"
                    x-html="getError('{{ $field['id'] }}')"
                    {{ empty($field['error']) ? 'x-cloak' : '' }}
                >
                    {{ ! empty($field['error']) ? esc_html($field['error']) : '' }}
                </p>

                @switch($field['type'])
                    @case('email')
                    @case('text')
                        <input
                            class="block-form__input"
                            type="{{ $field['type'] }}"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            {!! ! empty($field['placeholder']) ? sprintf('placeholder="%s"', $field['placeholder']) : '' !!}
                            {!! ! empty($field['autocomplete']) ? sprintf('autocomplete="%s"', $field['autocomplete']) : '' !!}
                            {!! ! empty($field['required']) ? 'required' : '' !!}
                            {!! ! empty($field['error']) ? 'aria-invalid=true' : '' !!}
                            x-bind:aria-invalid="hasError('{{ $field['id'] }}')"
                        />

                        @break
                    @case('textarea')
                        <textarea
                            class="block-form__textarea"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            rows="6"
                            {!! ! empty($field['placeholder']) ? sprintf('placeholder="%s"', $field['placeholder']) : '' !!}
                            {!! ! empty($field['required']) ? 'required' : '' !!}
                            {!! ! empty($field['error']) ? 'aria-invalid=true' : '' !!}
                            x-bind:aria-invalid="hasError('{{ $field['id'] }}')"
                        ></textarea>

                        @break
                    @case('hidden')
                        <input
                            type="hidden"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            value="{{ $field['value'] ?: '' }}"
                        />

                        @break
                @endswitch
            </fieldset>
        @endforeach

        <p
            class="block-form__notice {{ ! empty($success) ? '-success' : '-error' }}"
            role="{{ ! empty($success) ? 'status' : 'alert' }}"
            aria-live="polite"
            x-show="hasNotice()"
            x-html="getNotice()"
            x-bind:class="{ '-success': hasSuccess(), '-error': ! hasSuccess() }"
            x-bind:role="hasSuccess() ? 'status' : 'alert'"
            {{ empty($notice) ? 'x-cloak' : '' }}
        >
            {{ $notice }}
        </p>

        <x-button
            type="submit"
            class="block-form__submit"
            x-bind:disabled="loading"
        >
            {{ __('Submit', 'vilare') }}
        </x-button>
    </form>
</div>
