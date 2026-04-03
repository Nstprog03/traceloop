<template>
  <input-wrapper :model="model">
    <select
      :required="model.required"
      :name="model.name"
      :id="model.id"
      :disabled="model.readonly"
      v-model="model.value"
      :style="{ backgroundColor: model.inputBgColor }"
      class="form-select rounded-0 mb-3 border-end-0 border-start-0"
      aria-label="Default select example"
    >
      <option
        v-for="item of model.options"
        :value="item.value"
        :key="item.value"
      >
        {{ item.label }}
      </option>
    </select>
    <template #modal>
      <app-modal :id="'modal-' + model.id">
        <div class="col-6">
          <div class="mb-3">
            <label :for="'selectName-' + model.id" class="form-label">
              Name
            </label>
            <input
              type="text"
              v-model="model.name"
              class="form-control"
              :id="'selectName-' + model.id"
            />
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start mb-3">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="model.required"
              :id="'selectRequired-' + model.id"
            />
            <label class="form-check-label" :for="'selectRequired-' + model.id">
              Required
            </label>
          </div>
        </div>
        <div class="col-12">
          <div
            class="d-flex justify-content-between align-items-center mt-4 mb-3"
          >
            <h6 class="text-start my-0">Options</h6>
            <button class="btn btn-success btn-sm" @click="addNewOption">
              Add new
            </button>
          </div>
          <div>
            <div
              class="row mb-3"
              v-for="(option, index) of model.options"
              :key="index"
            >
              <div class="col-5">
                <input
                  type="text"
                  v-model="option.label"
                  class="form-control"
                  :id="'select-label-' + model.id + '-' + index"
                />
              </div>
              <div class="col-5">
                <input
                  type="text"
                  v-model="option.value"
                  class="form-control"
                  :id="'select-value-' + model.id + '-' + index"
                />
              </div>
              <div class="col-1 align-self-center">
                <button
                  class="rmv-btn"
                  v-if="model.options.length > 2"
                  @click="removeOption(option)"
                >
                  <img
                    src="../../assets/img/icons/remove_icon.svg"
                    alt="remove"
                  />
                </button>
              </div>
            </div>
          </div>
        </div>
      </app-modal>
    </template>
  </input-wrapper>
</template>
<script>
import InputWrapper from "../InputWrapper.vue";
import { mapGetters } from "vuex";

export default {
  name: "SelectOption",
  props: ["initialModel"],
  components: { InputWrapper },
  computed: {
    ...mapGetters(["getModelById"]),
    pageMode() {
      return this.$store.getters.getPageMode;
    },
    model() {
      return this.getModelById(this.initialModel.id) || {};
    },
  },
  methods: {
    removeOption(option) {
      this.model.options = this.model.options.filter(
        (el) => el.id !== option.id
      );
    },
    addNewOption() {
      this.model.options.push({
        label: `Option ${this.model.options.length + 1}`,
        value: `option ${this.model.options.length + 1}`,
        id: `radio-${this.model.options.length + 1}-${new Date().getTime()}`,
        selected: true,
      });
    },
  },
  mounted() {
    if (this.pageMode === "preview") {
      const data = {
        value: this.model.value,
        name: this.model.name,
        id: this.model.id,
      };
      this.$store.dispatch("setFinalFormModel", data);
    }
  },
};
</script>
<style scoped>
.form-select {
  min-width: 200px;
}
label {
  white-space: nowrap;
}
.rmv-btn {
  height: 14px;
  width: 14px;
  display: flex;
  align-items: center;
  justify-content: center;

  img {
    height: 14px;
    width: 14px;
  }
}
</style>
