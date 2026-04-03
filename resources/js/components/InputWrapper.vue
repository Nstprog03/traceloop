<template>
  <div class="position-relative input-wrapper pt-4">
    <div class="btn-wrapper" v-if="pageMode !== 'preview'">
      <button class="control-btn me-2" v-if="hasModal" @click="edit">
        <img src="../assets/img/icons/edit_icon.svg" alt="edit" />
      </button>
      <button class="control-btn me-1" @click="removeElement">
        <img src="../assets/img/icons/remove_icon.svg" alt="edit" />
      </button>
    </div>
    <slot></slot>
  </div>
  <slot name="modal"></slot>
</template>
<script>
import { Modal } from "bootstrap";
import "bootstrap";

export default {
  name: "InputWrapper",
  props: ["model"],
  computed: {
    pageMode() {
      return this.$store.getters.getPageMode;
    },
  },

  data() {
    return {
      hasModal: false,
      modalEl: null,
      isHovered: false,
    };
  },
  methods: {
    removeElement() {
      this.$el.parentNode.parentNode["style"].backgroundColor = "transparent";
      this.$el.parentNode.parentNode.removeChild(this.$el.parentNode);
      this.$store.dispatch("removeItem", this.model.id);
    },
    edit() {
      this.modalEl.show();
    },
  },
  mounted() {
    this.hasModal = this.$el.parentElement.getElementsByClassName("modal")[0];
    if (this.hasModal) {
      this.modalEl = new Modal("#modal-" + this.model.id);
    }
  },
};
</script>
<style scoped lang="scss">
.input-wrapper {
  .btn-wrapper {
    position: absolute;
    top: 5px;
    width: 100%;
    display: none;
    align-items: center;
    justify-content: flex-end;

    .control-btn {
      background: transparent;
      padding: 0;
      margin: 0;
      border: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      outline: none;
      height: 14px;
      width: 14px;

      img {
        height: 14px;
        width: 14px;
      }
    }
  }

  &:hover .btn-wrapper {
    display: flex;
  }
}
</style>
