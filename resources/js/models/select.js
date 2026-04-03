export default class SelectModel {
  constructor(model) {
    const {
      required = false,
      type = 'select',
      name = `select-${new Date().getTime()}`,
      id = `id-${new Date().getTime()}`,
      readonly = false,
      value = "option-1",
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
    this.required = required;
    this.name = name;
    this.id = id;
    this.value = value;
    this.options = options;
    this.readonly = readonly;
    this.type = type;
  }
}
