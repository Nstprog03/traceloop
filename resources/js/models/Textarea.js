export default class TextareaModel {
  constructor(model) {
    const {
      value = "",
      type = "textarea",
      required = false,
      placeholder = "",
      inputBgColor = "#F4FAFF",
      name = `text-area-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      rows = 7,
      maxLength = 150,
      readonly = false,
    } = model;
    this.value = value;
    this.type = type;
    this.required = required;
    this.placeholder = placeholder;
    this.inputBgColor = inputBgColor;
    this.name = name;
    this.id = id;
    this.rows = rows;
    this.maxLength = maxLength;
    this.readonly = readonly;
  }
}
