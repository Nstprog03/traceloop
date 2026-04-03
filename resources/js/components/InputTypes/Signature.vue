<template>
  <input-wrapper :model="model" v-if="!model.value && !isSumbission">
    <h6 class="text-center">Enter your signature here</h6>
    <div>
      <VueSignaturePad
        :custom-style="padStyle"
        height="250px"
        width="250px"
        :ref="`signaturePad-${model.id}`"
      />
      <div class="p-2 d-flex justify-content-center align-items-center">
        <button class="me-2" @click="undo">Undo</button>
        <button class="me-2" @click="clear">Clear</button>
        <button class="saveSignature" @click="save">Save</button>
      </div>
    </div>
  </input-wrapper>
  <input-wrapper v-if="model.value">
    <img :src="model.value" alt="Signature" style="width: 250px; height: 250px" />
  </input-wrapper>
</template>
<script>
import InputWrapper from "../InputWrapper.vue";
import { mapGetters } from "vuex";

export default {
  name: "SignatureInput",
  props: ["initialModel"],
  components: { InputWrapper },
  computed: {
    ...mapGetters(["getModelById", "getDataSubmittedState"]),
    padStyle() {
      return {
        margin: "0 auto",
        background: "#efefefa1",
      };
    },
    pageMode() {
      return this.$store.getters.getPageMode;
    },
    model() {
      return this.getModelById(this.initialModel.id) || {};
    },
    isFormSubmitted() {
      return this.getDataSubmittedState
    }
  },
  data() {
    return {
      componentWidth: 150,
      isSumbission: false
    };
  },
  watch: {
    isFormSubmitted(val) {
      if(val) this.save()
    }
  },
  methods: {
    save() {
      const { data } =
        this.$refs[`signaturePad-${this.model.id}`].saveSignature();
      this.model.value = data ? data : '';
    },
    undo() {
      this.$refs[`signaturePad-${this.model.id}`].undoSignature();
    },
    clear() {
      this.$refs[`signaturePad-${this.model.id}`].clearSignature();
    },
    detectWidth() {
      const droppedTarget = document.querySelectorAll("[drop-item='true']")[0];

      this.componentWidth =
        droppedTarget.offsetWidth < 250 ? 250 : droppedTarget.offsetWidth;
    },
  },
  mounted() {
    this.isSumbission = document.getElementById("app").getAttribute("data-page");
    if (this.pageMode === "preview") {
      const data = {
        value: this.model.value,
        name: this.model.name,
        id: this.model.id,
      };
      this.$store.dispatch("setFinalFormModel", data);
    }
  },
  created() {
    this.detectWidth();
  },
};
</script>
<style scoped></style>
