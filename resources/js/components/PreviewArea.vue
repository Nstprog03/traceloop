<template>
  <div
    ref="previewArea"
    v-html="code"
    class="drop-target"
    @dragenter.prevent
    @dragleave.prevent="dragLeave"
    @dragover.prevent="dragOver($event)"
    @drop="drop($event)"
  ></div>
</template>
<script>
import { createApp } from "vue";
import TextField from "./InputTypes/TextField.vue";
import TextArea from "./InputTypes/TextArea.vue";
import RadioGroup from "./InputTypes/RadioGroup.vue";
import CheckboxGroup from "./InputTypes/CheckboxGroup.vue";
import DatePicker from "./InputTypes/DatePicker.vue";
import NumberField from "./InputTypes/NumberField.vue";
import store from "../store";
import Signature from "./InputTypes/Signature.vue";
import AppModal from "./AppModal.vue";
import VueSignaturePad from "vue-signature-pad";
import TextInputModel from "../models/textInput";
import TextareaModel from "../models/Textarea";
import RadioModel from "../models/radio";
import CheckboxModel from "../models/checkbox";
import DatepickerModel from "../models/datepicker";
import NumberInputModel from "../models/NumberInput";
import SignatureModel from "../models/signature";
import SelectOption from "./InputTypes/SelectOption.vue";
import SelectModel from "../models/select";

export default {
  name: "PreviewArea",
  props: ["code"],
  computed: {
    pageMode() {
      return this.$store.getters.getPageMode;
    },
  },
  data() {
    return {
      pageState: "",
      readonly: false,
    }
  },
  methods: {
    removeHoveredClass() {
      document
        .getElementsByClassName("hovered")[0]
        ?.classList.remove("hovered");
    },
    dragOver(e) {
      const target = e.target;

      // if (target.tagName === "TD" || target.closest("td")) {
        this.removeHoveredClass();
        e.target.classList.add("hovered");
        //e.target.closest("td").classList.add("hovered");
      // }
    },
    drop: function (e) {
      e.preventDefault();
      const droppedField = e.dataTransfer.getData("field");
      const dropTarget = e.target;
      //const dropTarget = e.target.closest("td");

      this.deleteEmptyParagraph(dropTarget);
      dropTarget.setAttribute("data-name", droppedField);
      dropTarget.setAttribute("drop-item", true);
      if (droppedField) {
        let component;
        let model;

        switch (droppedField) {
          case "textarea":
            component = TextArea;
            model = new TextareaModel({});
            break;
          case "text":
            component = TextField;
            model = new TextInputModel({});
            break;
          case "radio":
            component = RadioGroup;
            model = new RadioModel({});
            break;
          case "select":
            component = SelectOption;
            model = new SelectModel({});
            break;
          case "checkbox":
            component = CheckboxGroup;
            model = new CheckboxModel({});
            break;
          case "datepicker":
            component = DatePicker;
            model = new DatepickerModel({});
            break;
          case "number":
            component = NumberField;
            model = new NumberInputModel({});
            break;
          case "signature":
            component = Signature;
            model = new SignatureModel({});
            break;
        }
        
        this.$store.dispatch("setFormModel", model);

        if (dropTarget) {
          dropTarget.setAttribute("data-id", model.id);
          const id = e.dataTransfer.getData("id");

          // Create a new Vue application instance
          const app = createApp(component, {
            initialModel: model,
          })
            .use(store)
            .use(VueSignaturePad);

          app.component("AppModal", AppModal);

          // Mount the instance to a new element
          const el = document.createElement("div");
          document.body.appendChild(el);
          app.mount(el);

          // Append the element to the drop target
          dropTarget.appendChild(el);

          if (id) {
            const movedEl = document.getElementById(id);

            movedEl.style.display = "block";
            e.target.appendChild(movedEl);
          }
        }
      }

      dropTarget.removeAttribute("drop-item");

      document
        .getElementsByClassName("hovered")[0]
        ?.classList.remove("hovered");
    },
    dragLeave(e) {
      // if (e.target.tagName === "TABLE") {
        this.removeHoveredClass();
      // }
    },
    initComponents(droppedField, dropTarget) {
      let component;
      let model;

      dropTarget.setAttribute("drop-item", true);

      const droppedFieldId = dropTarget.getAttribute("data-id");
      const obj = this.$store.getters.getModelById(droppedFieldId);

      if(!obj) return

      switch (droppedField) {
        case "textarea":
          component = TextArea;
          model = new TextareaModel(obj);
          break;
        case "text":
          component = TextField;
          model = new TextInputModel(obj);
          break;
        case "radio":
          component = RadioGroup;
          model = new RadioModel(obj);
          break;
        case "select":
          component = SelectOption;
          model = new SelectModel(obj);
          break;
        case "checkbox":
          component = CheckboxGroup;
          model = new CheckboxModel(obj);
          break;
        case "datepicker":
          component = DatePicker;
          model = new DatepickerModel(obj);
          break;
        case "number":
          component = NumberField;
          model = new NumberInputModel(obj);
          break;
        case "signature":
          component = Signature;
          model = new SignatureModel(obj);
          break;
      }
      
      if (this.pageState === 'submission') {
        model.readonly = this.readonly;
      }

      if (dropTarget) {
        dropTarget.innerHTML = "";

        // Create a new Vue application instance
        const app = createApp(component, {
          initialModel: model,
        })
          .use(store)
          .use(VueSignaturePad);

        app.component("AppModal", AppModal);

        // Mount the instance to a new element
        const el = document.createElement("div");
        document.body.appendChild(el);
        app.mount(el);

        // Append the element to the drop target
        dropTarget.appendChild(el);
      }
      dropTarget.removeAttribute("drop-item");
    },
    deleteEmptyParagraph(target) {
      const paragraphs = target.getElementsByTagName("p");
      for (let i = 0; i < paragraphs.length; i++) {
        let child = paragraphs[i].getElementsByTagName("span")[0];
        if (child && child.innerHTML === "&nbsp;") {
          target.removeChild(paragraphs[i]);
        }
      }
    },
  },
  mounted() {
    this.pageState = document.getElementById("app").getAttribute("data-page");
    if (this.pageState === 'submission') {
      this.readonly = true;
      this.$store.state.formModel.map(el => el.readonly = true)
    } 
    if (["edit", "preview"].includes(this.pageMode)) {
      this.$el.querySelectorAll("[data-name]").forEach((el) => {
        this.initComponents(el.getAttribute("data-name"), el);
      });
    }
  },
};
</script>
<style scoped></style>
