import { ajax } from '@scripts/utilities';

document.addEventListener('alpine:init', () => {
  window.Alpine.data('block_form', () => ({
    form: null,

    config: null,

    loading: false,

    init() {
      this.form = this.$refs.form;
      this.config = JSON.parse(this.$el.dataset.config);

      delete this.$el.dataset.config;
    },

    async submit() {
      this.loading = true;

      this.clearErrors();
      this.clearNotice();

      const response = await ajax({}, new FormData(this.form));

      if (response.success) {
        this.form.reset();
        this.setSuccess(true);
        this.setNotice(response.data.notice);
        this.setErrors(response.data.errors);
      } else {
        this.setSuccess(false);
        this.setNotice(response.data.notice);
        this.setErrors(response.data.errors);
      }

      this.loading = false;
    },

    hasError(field) {
      const item = this.config.fields.find(item => item.name === field);

      return item ? !!item.error : false;
    },

    getError(field) {
      const item = this.config.fields.find(item => item.name === field);

      return item ? item.error : '';
    },

    setError(error, field) {
      const item = this.config.fields.find(item => item.name === field);

      if (item) {
        item.error = error;
      }
    },

    clearErrors() {
      for (const item of this.config.fields) {
        this.setError('', item.name);
      }
    },

    setErrors(errors) {
      for (const item of this.config.fields) {
        if (errors[item.name]) {
          this.setError(errors[item.name], item.name);
        }
      }
    },

    hasNotice() {
      return typeof this.config.notice !== 'undefined' ? !!this.config.notice : false;
    },

    getNotice() {
      return this.hasNotice() ? this.config.notice : '';
    },

    setNotice(notice) {
      this.config.notice = notice;
    },

    clearNotice() {
      this.setNotice('');
    },

    hasSuccess() {
      return typeof this.config.success !== 'undefined' ? !!this.config.success : false;
    },

    setSuccess(success) {
      this.config.success = !!success;
    },
  }));
});
