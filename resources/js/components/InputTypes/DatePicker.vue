<template>
  <input-wrapper :model="model">
    <input
      :id="model.id"
      :name="model.name"
      v-model="model.value"
      :disabled="model.readonly"
      :required="model.required"
      class="form-control mb-3 border-end-0 border-start-0 rounded-0"
      :type="model.type"
    />
    <template #modal>
      <app-modal :id="'modal-' + model.id">
        <div class="col-6">
          <div class="mb-3">
            <label :for="'dateName-' + model.id" class="form-label">
              Name
            </label>
            <input
              type="text"
              v-model="model.name"
              class="form-control"
              :id="'dateName-' + model.id"
            />
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start mb-3">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="model.required"
              :id="'dateRequired-' + model.id"
            />
            <label class="form-check-label" :for="'dateRequired-' + model.id">
              Required
            </label>
          </div>
        </div>
        <div class="col-12">
          <div class="form-check text-start mb-3">
            <input
              class="form-check-input"
              type="checkbox"
              v-model="timeChecked"
              @change="dateTimeChange"
              :id="'dateTime-' + model.id"
            />
            <label class="form-check-label" :for="'dateTime-' + model.id">
              Date and Time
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
  name: "DatePicker",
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
  data() {
    return {
      timeChecked: false,
    };
  },
  methods: {
    dateTimeChange() {
      this.model.type = this.timeChecked ? "datetime-local" : "date";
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
<style scoped></style>
