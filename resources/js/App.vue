<template>
  <section v-if="isPageLoaded">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-12" v-if="!isPreviewMode">
          <h1 class="text-center mt-5">Form Builder</h1>
        </div>
        <div class="alert alert-danger" role="alert" v-if="errorMessage">
          {{ errorMessage }}
        </div>
        <form v-if="!isPreviewMode" class="needs-validation" :class="{'was-validated': !isFormValid}" novalidate ref="form">
          <div class="row">
            <div class="col-12 text-end my-4">
              <button class="btn btn-primary me-2" :disabled="isLoading" @click.prevent="save">Save</button>
            </div>
            <div class="col-4">
              <div>
                <label for="formName" class="form-label">Form Name</label>
                <input v-model="formNameModel" type="text" class="form-control" id="formName" placeholder="Form Name" required>
                <div class="invalid-feedback">This field is required</div>
              </div>
            </div>
            <div class="col-4">
              <div>
                <label for="formId" class="form-label">Form Id</label>
                <input v-model="formIdModel" type="text" class="form-control" id="formId" placeholder="Form Id" required>
                <div class="invalid-feedback">This field is required</div>
              </div>
            </div>
            <div class="col-4">
              <label class="form-label">Form Type</label>
              <select v-model="formTypeModel" class="form-select" required>
                <option selected>Form Type</option>
                <option value="1">Normal</option>
                <option value="2">Submission</option>
              </select>
              <div class="invalid-feedback">This field is required</div>
            </div>
            <div class="col-12 pt-5" v-show="!isFormRendered">
              <div>
                <label for="codeTextArea" class="form-label d-block text-center">
                  Enter your code here
                </label>
                <textarea
                    class="form-control"
                    rows="15"
                    v-model="codeModel"
                    aria-label="With textarea"
                    id="codeTextArea"
                    required
                >
                </textarea>
                <div class="invalid-feedback">This field is required</div>
              </div>
              <button :disabled="!codeModel.length" class="btn mt-3 btn-success" @click.stop.prevent="isFormRendered = true">Render Form</button>
            </div>
          </div>
        </form>
        <div class="col-12">
          <div class="row no-gutters justify-content-center">
            <div
                v-if="!isPreviewMode  && isFormRendered"
                class="col-12 col-md-10 col-xl-7 mt-5 mx-auto position-sticky top-20"
            >
              <form-controls v-if="codeModel.length"></form-controls>
            </div>
            <div class="row">
              <div v-if="isPreviewMode" class="col-md-12 mb-5">
                <div class="d-flex float-end">
                  <div v-if="visitId">
                    <button
                      class="btn btn-success me-2"
                      type="button"
                      @click="printPage">
                        Print
                    </button>
                  </div>
                  <div v-else>
                    <button 
                      :disabled="isLoading"
                      class="btn btn-success me-2"
                      type="button"
                      v-if="!dataIsSubmitted && !isSumbission"
                      @click.prevent="submitPreviewForm">
                        Submit Data
                    </button>
                  </div>
                  <button 
                    :disabled="isLoading"
                    v-show="associatedFormId" 
                    class="btn btn-success me-2"
                    type="button"
                    v-if="userType == '8' || userType == '10'"
                    @click.prevent="approvePreviewForm">
                      Approve
                  </button>
                </div>
              </div>
              <div v-show="associatedFormId" class="col-md-12">
                <h2 class="h3 mb-4 text-center">{{ donorName }} of {{ collectionException }} form submission</h2>
                <input type="hidden" name="user_type" class="form-control" value="{{ userType}}" id="user_type" />
                <!-- Notes section -->
                <div class="col-md-12 mb-3 mt-3" v-show="userType == '6'">
                  <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" v-model="notes_by_nurse" id="notes_by_nurse" rows="3"></textarea>
                </div>
                <div class="col-md-12 mb-3 mt-3" v-show="userType == '8'">
                  <textarea name="notes_by_qa" class="form-control" placeholder="Notes" v-model="notes_by_qa" id="notes_by_qa" rows="3"></textarea>
                </div>
                <div class="col-md-12 mb-3 mt-3" v-show="userType == '10'">
                  <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" v-model="notes_by_cmo" id="notes_by_cmo" rows="3"></textarea>
                </div>
              </div>
              <preview-area v-if="isFormRendered" :code="codeModel"></preview-area>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import PreviewArea from "./components/PreviewArea.vue";
import FormControls from "./components/FormControls.vue";
import ApiService from "./services/api.service";
import { mapActions } from "vuex";
import { toast } from 'vue3-toastify';

export default {
  name: "App",
  components: {
    FormControls,
    PreviewArea,
  },
  computed: {
    isLoading() {
      return this.$store.getters.getLoadingState;
    }
  },
  data() {
    return {
      isFormRendered: false,
      codeModel: "",
      formNameModel: "",
      formTypeModel: "",
      formIdModel: "",
      isFormValid: true,
      errorMessage: "",
      putUrl: "",
      getUrl: "",
      id: "",
      userId: "",
      pageState: "",
      isPageLoaded: false,
      isPreviewMode: false,
      dataIsSubmitted: false,
      isSumbission: false,
      activityId: "",
      associatedFormId: "",
      notes_by_nurse: "",
      notes_by_qa: "",
      notes_by_cmo: "",
      donorName: "",
      collectionException: "",
      userType: "",
      visitId: "",
    };
  },
  methods: {
    ...mapActions(["setLoadingState"]),
    async getFormData() {
      await ApiService.get(this.getUrl).then(result => {
        this.formIdModel = result.data.formData.form_id;
        this.formNameModel = result.data.formData.form_name;
        this.formTypeModel = result.data.formData.type;
        this.codeModel = result.data.formData.form_data
        this.id = result.data.formData.id
        result.data.formData.form_settings.forEach(el => {
          this.$store.dispatch('setFormModel', el)
        })
        this.isPageLoaded = true;
      })
    },
    save() {
      this.errorMessage = "";
      this.isFormValid = this.$refs.form.checkValidity();

      if (!this.isFormValid) return;

      const code = this.$el.querySelector(".drop-target").innerHTML;
      const data = {
        form_settings: this.$store.getters.getFormModel,
        form_id: this.formIdModel,
        form_name: this.formNameModel,
        form_type: this.formTypeModel,
        form_data: code,
      };
      this.setLoadingState(true)
      if(this.pageState !== "edit") {
        ApiService.post('/api/forms/store', data)
            .then((response) => {
              this.setLoadingState(false)
              toast.success(response.data.message);
              setTimeout(() => {
                window.location.href = response.data.redirect_to;
              }, 4000)
            })
            .catch((error) => {
              this.setLoadingState(false)
              this.errorMessage = error.response.data.message;
            });
      } else {
        data.id = this.id;
        ApiService.put(this.putUrl, data)
            .then((response) => {
              toast.success(response.data.message);
              setTimeout(() => {
                window.location.href = response.data.redirect_to;
              }, 4000)
            })
            .catch((error) => {
              this.setLoadingState(false)
              this.errorMessage = error.response.data.message;
            });
      }
    },
    printPage() {
      // Call the browser's print functionality
      window.print();
    },
    async submitPreviewForm() {

      await this.$store.dispatch('setDataSubmittedState', true)

      const data = {
        form_data: this.$store.getters.getFormModel,
        form_id: this.formIdModel,
        form_name: this.formNameModel,
        form_type: this.formTypeModel,
        user_id: this.userId,
        activity_id: this.activityId,
        associate_form_id: this.associatedFormId,
        notes_by_nurse: this.notes_by_nurse,
      };
      this.setLoadingState(true)
      setTimeout(() => {
        ApiService.post('/api/forms/submit/'+this.formIdModel, data)
            .then((response) => {
              this.setLoadingState(false)
              this.dataIsSubmitted = true;
              toast.success(response.data.message);
            })
            .catch((error) => {
              this.setLoadingState(false)
              toast.error(error.response.data.message);
            });
      }, 500)
    },
    approvePreviewForm() {
      const data = {
        associate_form_id: this.associatedFormId,
        notes_by_qa: this.notes_by_qa,
        userType: this.userType,
        notes_by_cmo: this.notes_by_cmo,
      };
      this.setLoadingState(true)
      ApiService.post('/api/approve', data)
          .then((response) => {
            this.setLoadingState(false)
            toast.success(response.data.message);
          })
          .catch((error) => {
            this.setLoadingState(false)
            toast.error(error.response.data.message);
          });
    },
  },
  async mounted() {
    const parentEl = this.$el.parentNode;
    this.pageState = parentEl.getAttribute("data-action");
    this.isSumbission = document.getElementById("app").getAttribute("data-page");
    await this.$store.dispatch('setPageMode', this.pageState)
    if (this.pageState === 'edit') {
      this.isFormRendered = true;
      this.getUrl = parentEl.getAttribute("data-get-route");
      this.putUrl = parentEl.getAttribute("data-update-route");
	  this.taskId = parentEl.getAttribute("data-task-id");
      this.trainingId = parentEl.getAttribute("data-training-id");	  	  
      await this.getFormData()
    } else if (this.pageState === 'preview') {
      this.isFormRendered = true;
      this.userId = parentEl.getAttribute("data-user-id");
      this.getUrl = parentEl.getAttribute("data-get-route");
      this.activityId = parentEl.getAttribute("data-activity-id");
      this.associatedFormId = parentEl.getAttribute("data-associated_form-id");
      this.donorName = parentEl.getAttribute("data-donor-name");
      this.collectionException = parentEl.getAttribute("data-collection-exception");
      this.userType = parentEl.getAttribute("data-user-type");
      this.visitId = parentEl.getAttribute("data-visit-id");
      this.isPreviewMode = true;
      await this.getFormData()
    } else this.isPageLoaded = true;
  }
};
</script>

<style>
.form-control {
  min-width: 150px;
}

.top-20 {
   top: 20px;
   z-index: 1000;
}
</style>
