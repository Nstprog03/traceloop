export default class DatepickerModel {
  constructor(model) {
    const {
      value = "",
      type = "date",
      required = false,
      name = `date-name-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      readonly = false,
    } = model;
    this.value = value;
    this.type = type;
    this.required = required;
    this.name = name;
    this.id = id;
    this.readonly = readonly;
  }
}
