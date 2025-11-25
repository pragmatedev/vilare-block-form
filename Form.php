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
                'fields.*.type' => 'required|in:email,text,textarea,hidden',
                'fields.*.id' => 'required|string',
                'fields.*.name' => 'required|string',
                'fields.*.label' => 'required_unless:fields.*.type,hidden|string',
                'fields.*.value' => 'nullable',
                'fields.*.placeholder' => 'present|string',
                'fields.*.required' => 'present|boolean',
                'fields.*.autocomplete' => 'present|string',
                'fields.*.error' => 'present|string',
                'labels' => 'required|array',
                'labels.*' => 'required|string',
                'notice' => 'present|string',
                'success' => 'present|boolean',
            ]
        );
        $this->setData(
            [
                'action' => '',
                'fields' => [],
                'labels' => [
                    'submit' => __('Submit', 'vilare'),
                ],
                'notice' => '',
                'success' => false,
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
                'error' => ! empty($field['error']) ? $field['error'] : '',
            ],
            $data['fields']
        );

        return $data;
    }

    /**
     * @filter vilare_blocks_form_data 1
     */
    public function setNotice(array $data): array
    {
        if (isset($_GET['success'])) {
            if (! empty($_GET['success'])) {
                $data['success'] = true;
                $data['notice'] = __('Your message has been sent successfully.', 'vilare');
            } else {
                $data['success'] = false;
                $data['notice'] = __('Your message has not been sent.', 'vilare');
            }
        }

        return $data;
    }
}
