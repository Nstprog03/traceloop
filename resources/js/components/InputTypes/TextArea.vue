<template>
  <input-wrapper :model="model">
    <textarea
      class="form-control rounded-0 cursor-grab border-end-0 border-start-0"
      :id="model.id"
      :required="model.required"
      :name="model.name"
      :placeholder="model.placeholder"
      :rows="model.rows"
      v-model="model.value"
      :disabled="model.readonly"
      :maxlength="model.maxLength"
      :style="{ backgroundColor: model.inputBgColor }"
    >
    </textarea>
    <template #modal>
      <app-modal :id="'modal-' + model.id">
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaColor-' + model.id" class="form-label">
              Input background color
            </label>
            <input
              type="color"
              class="form-control form-control-color"
              :id="'textAreaColor-' + model.id"
              v-model="model.inputBgColor"
              title="Choose your color"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaPlaceholder-' + model.id" class="form-label">
              Placeholder
            </label>
            <input
              type="text"
              v-model="model.placeholder"
              class="form-control"
              :id="'textAreaPlaceholder-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaName-' + model.id" class="form-label">
              Name
            </label>
            <input
              type="text"
              v-model="model.name"
              class="form-control"
              :id="'textAreaName-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaValue-' + model.id" class="form-label">
              Value
            </label>
            <input
              type="text"
              v-model="model.value"
              class="form-control"
              :id="'textAreaValue-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaRow-' + model.id" class="form-label">
              Rows
            </label>
            <input
              type="number"
              v-model="model.rows"
              class="form-control"
              :id="'textAreaRow-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textAreaMaxLength-' + model.id" class="form-label">
              Max Length
            </label>
            <input
              type="number"
              v-model="model.maxLength"
              class="form-control"
              :id="'textAreaMaxLength-' + model.id"
            />
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="model.required"
              :id="'textAreaRequired-' + model.id"
            />
            <label
              class="form-check-label"
              :for="'textAreaRequired-' + model.id"
            >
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
  name: "TextArea",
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
