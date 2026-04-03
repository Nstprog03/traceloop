<template>
  <div class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-6">
              <div class="mb-3">
                <label for="tdBgColor" class="form-label">
                  Table Data Cell Color
                </label>
                <input
                  type="color"
                  class="form-control form-control-color"
                  id="tdBgColor"
                  v-model="tdBgColor"
                  @input="bgColorChange"
                  title="Choose your color"
                />
              </div>
            </div>
            <slot></slot>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  name: "AppModal",
  data() {
    return {
      tdBgColor: "#FFFFFF",
    };
  },
  methods: {
    bgColorChange() {
      this.$el.closest("td").style.backgroundColor = this.tdBgColor;
    },
  },
};
</script>
<style scoped></style>
