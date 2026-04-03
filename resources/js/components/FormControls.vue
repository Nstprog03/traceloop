<template>
  <ul class="list-group">
    <li
      class="list-group-item text-center list-group-item-action"
      v-for="(field, index) in fields"
      :key="index"
      :draggable="true"
      @dragstart="dragStart(field, $event)"
    >
      {{ field.text }}
    </li>
  </ul>
</template>
<script>
export default {
  name: "FormControls",
  data() {
    return {
      fields: [
        {
          text: "Text Field",
          value: "text",
        },
        {
          text: "Text Area",
          value: "textarea",
        },
        {
          text: "Number",
          value: "number",
        },
        {
          text: "Radio Group",
          value: "radio",
        },
        {
          text: "Select",
          value: "select",
        },
        {
          text: "Checkbox Group",
          value: "checkbox",
        },
        {
          text: "Datepicker",
          value: "datepicker",
        },
        {
          text: "Signature",
          value: "signature",
        },
      ],
    };
  },
  methods: {
    dragStart(field, event) {
      event.dataTransfer.setData("field", field.value);
    },
  },
};
</script>
<style scoped lang="scss">
.list-group {
  -webkit-box-shadow: 3px 3px 16px -1px rgba(0, 0, 0, 0.5);
  box-shadow: 3px 3px 16px -1px rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  flex-direction: row;
  border-radius: 5px;
  border: none;

  &-item {
    border: none;
    padding: 5px;
    font-size: 14px;
    cursor: grab;
    white-space: nowrap;
    border-radius: 0;
    background: #4a75c3;
    color: #fff;

    &:first-child {
      border-radius: 5px 0 0 5px;
    }

    &:last-child {
      border-radius: 0 5px 5px 0;
    }

    &:not(:last-child) {
      border-right: 1px solid rgba(0, 0, 0, 0.125);
    }

    &-action:hover {
      background-color: #fff;
    }
  }
}
</style>
