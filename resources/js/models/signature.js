export default class SignatureModel {
  constructor(model) {
    const {
      type = "signature",
      id = `id-${new Date().getTime()}`,
      value = null,
    } = model;
    this.type = type;
    this.id = id;
    this.value = value;
  }
}
