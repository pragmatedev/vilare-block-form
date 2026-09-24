## Layout

![screenshot](./screenshot.png)

## Ussage

Render the form component using the `block('form')->render()` function and provide the `action` and `fields` properties there.

```blade [template.blade.php]
{!!
    block('form')->render([
        'action' => 'contact',
        'fields' => [
            [
                'type' => 'text',
                'id' => 'name',
                'name' => 'name',
                'label' => __('Full Name', 'vilare'),
                'placeholder' => __('First and last name', 'vilare'),
                'autocomplete' => 'name',
                'required' => true,
            ],
            [
                'type' => 'email',
                'id' => 'email',
                'name' => 'email',
                'label' => __('Email', 'vilare'),
                'placeholder' => __('Email', 'vilare'),
                'autocomplete' => 'email',
                'required' => true,
            ],
            [
                'type' => 'textarea',
                'id' => 'message',
                'name' => 'message',
                'label' => __('Message', 'vilare'),
                'placeholder' => __('Message', 'vilare'),
                'autocomplete' => 'off',
                'required' => true,
            ],
        ],
    ])
!!}
```

Create a form handler for submission. Both `POST` and `AJAX` methods are supported so choose the one that fits your requirements. Use the value provided in the `action` field of form to catch submission.

### POST

```php
/**
 * @action admin_post_contact
 * @action admin_post_nopriv_contact
 */
public function post(): void
{
    $data = vilare()->validation()->validate(
        [
            'name' => ! empty($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '',
            'email' => ! empty($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '',
            'message' => ! empty($_POST['message']) ? sanitize_text_field(wp_unslash($_POST['message'])) : '',
            'action' => ! empty($_POST['action']) ? sanitize_text_field(wp_unslash($_POST['action'])) : '',
            'nonce' => ! empty($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '',
            'referer' => ! empty($_POST['referer']) ? sanitize_text_field(wp_unslash($_POST['referer'])) : '',
        ],
        [
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string|min:25',
            'action' => 'required|string',
            'nonce' => 'required|string',
            'referer' => 'nullable|url',
        ]
    );

    $error = new \WP_Error();

    if (is_wp_error($data)) {
        $data->export_to($error);
    } elseif (! wp_verify_nonce($data['nonce'], $data['action'])) {
        $error->add('nonce', __('The nonce field is invalid.', 'vilare'));
    }

    if (! $error->has_errors()) {
        $config = [
            'to' => get_option('admin_email'),
            'subject' => __('New Contact Message', 'vilare'),
            'message' => join(
                "\r\n",
                [
                    sprintf(__('Name: %s', 'vilare'), esc_html($data['name'])),
                    sprintf(__('Email: %s', 'vilare'), esc_html($data['email'])),
                    sprintf(__('Message: %s', 'vilare'), esc_html($data['message'])),
                ]
            ),
            'headers' => [
                'Content-Type: text/html; charset=UTF-8',
            ],
        ];

        $result = wp_mail($config['to'], $config['subject'], $config['message'], $config['headers']);

        if (empty($result)) {
            $error->add('general', __('Failed to send email.', 'vilare'));
        }
    }

    if ($error->has_errors()) {
        wp_die(esc_html($error->get_error_message()));
    } else {
        wp_safe_redirect(add_query_arg('success', 1, ! empty($data['referer']) ? $data['referer'] : home_url()));
        exit;
    }
}
```

### AJAX

```php
/**
 * @action wp_ajax_contact
 * @action wp_ajax_nopriv_contact
 */
public function ajax()
{
    $data = vilare()->validation()->validate(
        [
            'name' => ! empty($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '',
            'email' => ! empty($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '',
            'message' => ! empty($_POST['message']) ? sanitize_text_field(wp_unslash($_POST['message'])) : '',
            'nonce' => ! empty($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '',
            'referer' => ! empty($_POST['referer']) ? sanitize_text_field(wp_unslash($_POST['referer'])) : '',
            'redirect' => ! empty($_POST['redirect']) ? esc_url_raw(wp_unslash($_POST['redirect'])) : '',
        ],
        [
            'name' => 'required|string',
            'email' => 'required|string',
            'message' => 'required|string',
            'nonce' => 'required|string',
            'referer' => 'nullable|url',
            'redirect' => 'nullable|safe_url',
        ]
    );

    $error = new \WP_Error();

    if (is_wp_error($data)) {
        $data->export_to($error);
    } elseif (! wp_verify_nonce($data['nonce'], 'contact')) {
        $error->add('nonce', __('The nonce field is invalid.', 'vilare'));
    }

    if (! $error->has_errors()) {
        $config = [
            'to' => get_option('admin_email'),
            'subject' => __('New Contact Message', 'vilare'),
            'message' => join(
                "\r\n",
                [
                    sprintf(__('Name: %s', 'vilare'), esc_html($data['name'])),
                    sprintf(__('Email: %s', 'vilare'), esc_html($data['email'])),
                    sprintf(__('Message: %s', 'vilare'), esc_html($data['message'])),
                ]
            ),
            'headers' => [
                'Content-Type: text/html; charset=UTF-8',
            ],
        ];

        $result = wp_mail($config['to'], $config['subject'], $config['message'], $config['headers']);

        if (empty($result)) {
            $error->add('general', __('Failed to send email.', 'vilare'));
        }
    }

    if ($error->has_errors()) {
        wp_send_json_error(
            [
                'notice' => $error->get_error_message('general'),
                'errors' => array_combine(
                    $error->get_error_codes(),
                    $error->get_error_messages()
                ),
            ]
        );
    } else {
        wp_send_json_success(
            [
                'notice' => __('Your message has been sent successfully.', 'vilare'),
                'errors' => [],
                'redirect' => ! empty($data['redirect']) ? wp_validate_redirect($data['redirect'], '') : '',
            ]
        );
    }
}
```
