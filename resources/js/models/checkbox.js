export default class CheckboxModel {
  constructor(model) {
    const {
      type = "checkbox",
      required = false,
      value = [],
      inline = true,
      name = `checkbox-group-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      other = false,
      readonly = false,
      options = [
        {
          id: `check-1-${new Date().getTime()}`,
          label: "Option 1",
          value: "option-1",
          selected: false,
        },
      ],
    } = model;
    this.type = type;
    this.required = required;
    this.inline = inline;
    this.value = value;
    this.name = name;
    this.id = id;
    this.other = other;
    this.readonly = readonly;
    this.options = options;
  }
}
