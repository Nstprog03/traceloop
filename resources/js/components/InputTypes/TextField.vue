<template>
  <input-wrapper :model="model">
    <input
      type="text"
      :required="model.required"
      :name="model.name"
      :placeholder="model.placeholder"
      class="form-control rounded-0 mb-3 border-end-0 border-start-0"
      :id="model.id"
      :disabled="model.readonly"
      v-model="model.value"
      :style="{ backgroundColor: model.inputBgColor }"
    />
    <template #modal>
      <app-modal :id="'modal-' + model.id">
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textFieldColor-' + model.id" class="form-label">
              Input background color
            </label>
            <input
              type="color"
              class="form-control form-control-color"
              :id="'textFieldColor-' + model.id"
              v-model="model.inputBgColor"
              title="Choose your color"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textFieldPlaceholder-' + model.id" class="form-label"
              >Placeholder</label
            >
            <input
              type="text"
              v-model="model.placeholder"
              class="form-control"
              :id="'textFieldPlaceholder-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textFieldName-' + model.id" class="form-label">
              Name
            </label>
            <input
              type="text"
              v-model="model.name"
              class="form-control"
              :id="'textFieldName-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textFieldValue-' + model.id" class="form-label"
              >Value</label
            >
            <input
              type="text"
              v-model="model.value"
              class="form-control"
              :id="'textFieldValue-' + model.id"
            />
          </div>
        </div>
        <div class="col-6">
          <div class="mb-3">
            <label :for="'textFieldMaxLength-' + model.id" class="form-label"
              >Max Length</label
            >
            <input
              type="number"
              v-model="model.maxLength"
              class="form-control"
              :id="'textFieldMaxLength-' + model.id"
            />
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="model.required"
              :id="'textFieldRequired-' + model.id"
            />
            <label
              class="form-check-label"
              :for="'textFieldRequired-' + model.id"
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
  name: "TextField",
  components: { InputWrapper },
  props: ["initialModel"],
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
    dragStart(e) {
      e.dataTransfer.setData("id", e.target.id);
      setTimeout(() => {
        e.target.style.display = "none";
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
