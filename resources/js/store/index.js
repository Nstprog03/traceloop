import { createStore } from "vuex";

export default createStore({
  state() {
    return {
      formModel: [],
      finalFormModel: [],
      pageMode: null,
      isLoading: false,
      iaDataSubmitted: false
    };
  },
  getters: {
    getFormModel(state) {
      return state.formModel
    },
    getModelById: (state) => (id) => {
      return state.formModel.find(model => model.id === id);
    },
    getFinalFormModel(state) {
      return state.finalFormModel
    },
    getPageMode(state) {
      return state.pageMode
    },
    getLoadingState(state) {
      return state.isLoading
    },
    getDataSubmittedState(state) {
      return state.iaDataSubmitted
    }
  },
  mutations: {
    formModel(state, data) {
      state.formModel.push(data);
    },
    finalFormModel(state, data) {
      state.finalFormModel.push(data);
    },
    removeItemById(state, id) {
      state.formModel = state.formModel.filter((el) => {
        return el.id !== id;
      });
    },
    pageMode(state, data) {
      state.pageMode = data;
    },
    isLoading(state, data) {
      state.isLoading = data;
    },
    iaDataSubmitted(state, data) {
      state.iaDataSubmitted = data;
    }
  },
  actions: {
    setFormModel({ commit }, data) {
      commit("formModel", data);
    },
    setFinalFormModel({ commit }, data) {
      commit("finalFormModel", data);
    },
    removeItem({ commit }, data) {
      commit("removeItemById", data);
    },
    setPageMode({ commit }, data) {
      commit("pageMode", data)
    },
    setLoadingState({ commit }, data) {
      commit("isLoading", data)
    },
    setDataSubmittedState({ commit }, data) {
      commit("iaDataSubmitted", data)
    }
  },
  modules: {},
});
