export default class RadioModel {
  constructor(model) {
    const {
      type = "radio",
      required = false,
      name = `radio-group-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      inline = true,
      value = "option-1",
      readonly = false,
      options = [
        {
          label: "Option 1",
          value: "option-1",
          id: `radio-1-${new Date().getTime()}`,
        },
        {
          label: "Option 2",
          value: "option-2",
          id: `radio-2-${new Date().getTime()}`,
        },
      ],
    } = model;
    this.type = type;
    this.required = required;
    this.name = name;
    this.id = id;
    this.inline = inline;
    this.value = value;
    this.readonly = readonly;
    this.options = options;
  }
}
