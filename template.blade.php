<div
    {{
        $attributes->class(['block-form'])->merge([
            'x-data' => 'block_form',
            'x-bind:class' => '{ "-loading": loading }',
            'data-config' => wp_json_encode([
                'action' => $action,
                'fields' => $fields,
                'labels' => $labels,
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
                @class(['block-form__fieldset', '-required' => ! empty($field['required'])])
                data-id="{{ $field['id'] }}"
                data-type="{{ $field['type'] }}"
            >
                @switch($field['type'])
                    @case('email')
                    @case('number')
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
                            class="block-form__input"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            rows="8"
                            {!! ! empty($field['placeholder']) ? sprintf('placeholder="%s"', $field['placeholder']) : '' !!}
                            {!! ! empty($field['required']) ? 'required' : '' !!}
                            {!! ! empty($field['error']) ? 'aria-invalid=true' : '' !!}
                            x-bind:aria-invalid="hasError('{{ $field['id'] }}')"
                        ></textarea>

                        @break
                    @case('checkbox')
                        <input
                            class="block-form__input"
                            type="checkbox"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                        />

                        @break
                    @case('select')
                        <select
                            class="block-form__input"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            {!! ! empty($field['autocomplete']) ? sprintf('autocomplete="%s"', $field['autocomplete']) : '' !!}
                            {!! ! empty($field['required']) ? 'required' : '' !!}
                            {!! ! empty($field['error']) ? 'aria-invalid=true' : '' !!}
                            x-bind:aria-invalid="hasError('{{ $field['id'] }}')"
                        >
                            @if (! empty($field['placeholder']))
                                <option
                                    value=""
                                    {!! ! empty($field['required']) ? 'disabled' : '' !!}
                                    @selected(empty($field['value']))
                                >
                                    {{ $field['placeholder'] }}
                                </option>
                            @endif

                            @foreach ($field['options'] as $option)
                                <option
                                    value="{{ $option['value'] }}"
                                    @selected((string) ($field['value'] ?? '') === (string) $option['value'])
                                >
                                    {!! wp_kses_post($option['label']) !!}
                                </option>
                            @endforeach
                        </select>

                        @break
                    @case('radio')
                        <div class="block-form__input-group">
                            @foreach ($field['options'] as $option)
                                <fieldset
                                    class="block-form__fieldset"
                                    data-id="{{ $field['id'] }}-{{ $option['value'] }}"
                                    data-type="{{ $field['type'] }}"
                                >
                                    <input
                                        class="block-form__input"
                                        type="radio"
                                        id="{{ $field['id'] }}-{{ $option['value'] }}"
                                        name="{{ $field['name'] }}"
                                        value="{{ $option['value'] }}"
                                    />

                                    <label
                                        class="block-form__label"
                                        for="{{ $field['id'] }}-{{ $option['value'] }}"
                                    >
                                        {!! wp_kses_post($option['label']) !!}
                                    </label>
                                </fieldset>
                            @endforeach
                        </div>

                        @break
                    @case('hidden')
                        <input
                            class="block-form__input"
                            type="hidden"
                            id="{{ $field['id'] }}"
                            name="{{ $field['name'] }}"
                            value="{{ $field['value'] ?: '' }}"
                        />

                        @break
                @endswitch

                @if (! empty($field['label']))
                    @if ($field['type'] === 'radio')
                        <div class="block-form__label">
                            {!! wp_kses_post($field['label']) !!}
                        </div>
                    @else
                        <label
                            class="block-form__label"
                            for="{{ $field['id'] }}"
                        >
                            {!! wp_kses_post($field['label']) !!}
                        </label>
                    @endif
                @endif

                <!-- prettier-ignore -->
                <p
                    class="block-form__error"
                    role="alert"
                    aria-live="polite"
                    x-show="hasError('{{ $field['id'] }}')"
                    x-html="getError('{{ $field['id'] }}')"
                    {{ empty($field['error']) ? 'x-cloak' : '' }}
                >{{ ! empty($field['error']) ? wp_kses_post($field['error']) : '' }}</p>
                <!-- prettier-ignore -->
            </fieldset>
        @endforeach

        <p
            class="block-form__notice"
            role="{{ $success !== false ? 'status' : 'alert' }}"
            aria-live="polite"
            x-show="hasNotice()"
            x-html="getNotice()"
            x-bind:role="hasSuccess() ? 'status' : 'alert'"
            {{ is_null($success) ? 'x-cloak' : '' }}
        >
            {!! ! empty($success) ? wp_kses_post($labels['success']) : wp_kses_post($labels['failed']) !!}
        </p>

        <x-button
            type="submit"
            class="block-form__submit"
            x-bind:disabled="loading"
        >
            {{ $labels['submit'] }}
        </x-button>
    </form>
</div>
