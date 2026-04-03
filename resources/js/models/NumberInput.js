export default class NumberInputModel {
  constructor(model) {
    const {
      value = "",
      type = "number",
      required = false,
      placeholder = "",
      minLength = 1,
      maxLength = 10,
      inputBgColor = "#F4FAFF",
      name = `number-input-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      readonly = false,
    } = model;
    this.value = value;
    this.type = type;
    this.required = required;
    this.placeholder = placeholder;
    this.minLength = minLength;
    this.maxLength = maxLength;
    this.inputBgColor = inputBgColor;
    this.name = name;
    this.id = id;
    this.readonly = readonly;
  }
}
