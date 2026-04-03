<template>
  <input-wrapper :model="model">
    <input
      :type="model.type"
      :required="model.required"
      :name="model.name"
      v-model="model.value"
      :disabled="model.readonly"
      :placeholder="model.placeholder"
      class="form-control rounded-0 mb-3 border-end-0 border-start-0"
      :style="{ backgroundColor: model.inputBgColor }"
      :id="model.id"
    />
    <template #modal>
      <app-modal :id="'modal-' + model.id">
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberColor-' + model.id" class="form-label">
              Input background color
            </label>
            <input
              type="color"
              class="form-control form-control-color"
              :id="'numberColor-' + model.id"
              v-model="model.inputBgColor"
              title="Choose your color"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberPlaceholder-' + model.id" class="form-label">
              Placeholder
            </label>
            <input
              type="text"
              v-model="model.placeholder"
              class="form-control"
              :id="'numberPlaceholder-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberName-' + model.id" class="form-label">
              Name
            </label>
            <input
              type="text"
              v-model="model.name"
              class="form-control"
              :id="'numberName-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberValue-' + model.id" class="form-label">
              Value
            </label>
            <input
              type="text"
              v-model="model.value"
              class="form-control"
              :id="'numberValue-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberMaxLength-' + model.id" class="form-label">
              Max Length
            </label>
            <input
              type="number"
              v-model="model.maxLength"
              class="form-control"
              :id="'numberMaxLength-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'numberMinLength-' + model.id" class="form-label">
              Min Length
            </label>
            <input
              type="number"
              v-model="model.minLength"
              class="form-control"
              :id="'numberMinLength-' + model.id"
            />
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="model.required"
              :id="'numberRequired-' + model.id"
            />
            <label class="form-check-label" :for="'numberRequired-' + model.id">
              Required
            </label>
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
  name: "NumberField",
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
