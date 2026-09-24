<?php

namespace Vilare\Blocks;

use Vilare\Core\Blocks\Block;

class Form extends Block
{
    public function __construct()
    {
        $this->setId('form');
        $this->setTitle('Form');
        $this->setSchema(
            [
                'action' => 'required|string',
                'fields' => 'required|array',
                'fields.*.type' => 'required|in:email,text,number,textarea,checkbox,radio,select,hidden',
                'fields.*.id' => 'required|string',
                'fields.*.name' => 'required|string',
                'fields.*.label' => 'required_unless:fields.*.type,radio,hidden|string',
                'fields.*.value' => 'nullable',
                'fields.*.placeholder' => 'present|string',
                'fields.*.required' => 'present|boolean',
                'fields.*.autocomplete' => 'present|string',
                'fields.*.options' => 'required_if:fields.*.type,radio,select|array',
                'fields.*.error' => 'present|string',
                'labels' => 'required|array',
                'labels.submit' => 'required|string',
                'labels.success' => 'required|string',
                'labels.failed' => 'required|string',
                'success' => 'nullable|boolean',
                'redirect' => 'nullable|safe_url',
            ]
        );
        $this->setData(
            [
                'action' => '',
                'fields' => [],
                'labels' => [
                    'submit' => __('Submit', 'vilare'),
                    'success' => __('Your message has been sent.', 'vilare'),
                    'failed' => __('Your message has not been sent.', 'vilare'),
                ],
                'success' => isset($_GET['success']) ? ! empty($_GET['success']) : null,
                'redirect' => '',
            ]
        );
    }

    /**
     * @filter vilare_blocks_form_data
     */
    public function addFields(array $data): array
    {
        $data['fields'][] = [
            'type' => 'hidden',
            'id' => 'nonce',
            'name' => 'nonce',
            'value' => wp_create_nonce($data['action']),
        ];

        $data['fields'][] = [
            'type' => 'hidden',
            'id' => 'action',
            'name' => 'action',
            'value' => $data['action'],
        ];

        $data['fields'][] = [
            'type' => 'hidden',
            'id' => 'referer',
            'name' => 'referer',
            'value' => home_url(add_query_arg(null, null)),
        ];

        if (! empty($data['redirect'])) {
            $data['fields'][] = [
                'type' => 'hidden',
                'id' => 'redirect',
                'name' => 'redirect',
                'value' => $data['redirect'],
            ];
        }

        return $data;
    }

    /**
     * @filter vilare_blocks_form_data 100
     */
    public function mapFields(array $data): array
    {
        $data['fields'] = array_map(
            fn (array $field) => [
                'type' => ! empty($field['type']) ? $field['type'] : '',
                'id' => ! empty($field['id']) ? $field['id'] : '',
                'name' => ! empty($field['name']) ? $field['name'] : '',
                'label' => ! empty($field['label']) ? $field['label'] : '',
                'value' => ! empty($field['value']) ? $field['value'] : null,
                'placeholder' => ! empty($field['placeholder']) ? $field['placeholder'] : '',
                'required' => ! empty($field['required']) ? $field['required'] : false,
                'autocomplete' => ! empty($field['autocomplete']) ? $field['autocomplete'] : '',
                'options' => ! empty($field['options']) ? $field['options'] : [],
                'error' => ! empty($field['error']) ? $field['error'] : '',
            ],
            $data['fields']
        );

        return $data;
    }
}
