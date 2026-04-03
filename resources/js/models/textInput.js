export default class TextInputModel {
  constructor(model) {
    const {
      value = "",
      type = "text",
      required = false,
      placeholder = "",
      inputBgColor = "#F4FAFF",
      name = `text-input-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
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
    this.maxLength = maxLength;
    this.readonly = readonly;
  }
}
