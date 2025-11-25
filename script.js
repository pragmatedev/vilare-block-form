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
      this.setSuccess(null);

      const payload = {};

      if (typeof window.vilare.captcha === 'function') {
        payload.captcha = await window.vilare.captcha();
      }

      const response = await ajax(payload, new FormData(this.form));

      if (response.success && response.data.redirect) {
        window.location.href = response.data.redirect;

        return;
      }

      if (response.success) {
        this.form.reset();
        this.setSuccess(true);

        if (response.data.notice) {
          this.setNotice(response.data.notice);
        }

        if (response.data.errors) {
          this.setErrors(response.data.errors);
        }
      } else {
        this.setSuccess(false);

        if (response.data.notice) {
          this.setNotice(response.data.notice);
        } else {
          this.setNotice(response.data.message);
        }

        if (response.data.errors) {
          this.setErrors(response.data.errors);
        }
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
      return !!this.getNotice();
    },

    getNotice() {
      if (this.config.success === true) {
        return this.config.labels.success;
      } else if (this.config.success === false) {
        return this.config.labels.failed;
      } else {
        return '';
      }
    },

    setNotice(notice) {
      if (this.config.success === true) {
        this.config.labels.success = notice;
      } else if (this.config.success === false) {
        this.config.labels.failed = notice;
      }
    },

    hasSuccess() {
      return this.config.success === true;
    },

    setSuccess(success) {
      this.config.success = success;
    },
  }));
});
