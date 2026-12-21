<template>
<div>
    <vx-card  v-permission="'courses_add_action'">
        <div class="vx-row">
            <div class="vx-col md:w-3/4 sm:w-3/4 w-full">
                <vs-button
                    icon-pack="feather"
                    icon="icon-arrow-left"
                    :to="`/admin/courses/${this.$route.params.university}`"
                    >Back to Course Listings</vs-button
                >
            </div>
            <div class="vx-col md:w-1/4 sm:w-1/4 w-full text-right">
                <vs-button
                    class="button-with-loading"
                    @click.prevent="saveCourse()"
                    >Save Course</vs-button
                >
                <vs-button
                    class="ml-4 mt-2"
                    type="border"
                    color="warning"
                    @click="resetForm"
                    >Reset</vs-button
                >
            </div>
        </div>
        <ValidationObserver ref="form">
            <form>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Title"
                            vid="title"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-input
                                class="w-full"
                                label="Course Title"
                                v-model="form.title"
                            />
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Qualification"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-input
                                type="text"
                                class="w-full"
                                label="Qualification"
                                v-model="form.qualification"
                            />
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Select University/Institute"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.university_id"
                                class="w-full select-large"
                                label="Select University/Institute"
                                placeholder="Select University/Institute"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="item.id"
                                    :text="item.title"
                                    v-for="(item, index) in universities"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <ValidationProvider
                            name="Next Start Date"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <label class="vs-select--label"
                                >Next Start Date</label
                            >
                            <flat-pickr
                                class="w-full"
                                label="Next Start Date"
                                placeholder="Next Start Date"
                                v-model="form.start_date"
                                :config="configFromdateTimePicker"
                            />
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <ValidationProvider
                            name="Category"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.category_id"
                                class="w-full select-large"
                                label="Select Category"
                                placeholder="Select Category"
                                autocomplete
                                v-on:change="getSubCategories"
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="item.id"
                                    :text="item.title"
                                    v-for="(item, index) in categories"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <ValidationProvider
                            name="Subcategory"
                            v-slot="{ errors }"
                            rules="required"
                        >
                            <vs-select
                                v-model="form.subcategory_id"
                                class="w-full select-large"
                                label="Select SubCategory"
                                placeholder="Select SubCategory"
                                autocomplete
                            >
                                <vs-select-item
                                    :key="index"
                                    :value="item.id"
                                    :text="item.title"
                                    v-for="(item, index) in subcategories"
                                    class="w-full"
                                />
                            </vs-select>
                            <span class="text-danger text-sm">
                                {{ errors[0] }}
                            </span>
                        </ValidationProvider>
                    </div>
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <vs-select
                            v-model="form.study_level_id"
                            class="w-full select-large"
                            label="Select Study Level"
                            placeholder="Select Study Level"
                            autocomplete
                        >
                            <vs-select-item
                                :key="index"
                                :value="item.id"
                                :text="item.title"
                                v-for="(item, index) in studyLevels"
                                class="w-full"
                            />
                        </vs-select>
                    </div>

                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <vs-select
                            v-model="form.country_id"
                            class="w-full select-large"
                            label="Select Country"
                            placeholder="Select Country"
                            autocomplete
                        >
                            <vs-select-item
                                :key="index"
                                :value="item.id"
                                :text="item.name"
                                v-for="(item, index) in countries"
                                class="w-full"
                            />
                        </vs-select>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/6 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="World Ranking"
                            v-model="form.world_ranking"
                        />
                    </div>
                    <div class="vx-col sm:w-1/3 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="World Ranking Source"
                            v-model="form.world_ranking_source"
                        />
                    </div>
                    <div class="vx-col sm:w-1/6 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="National Ranking"
                            v-model="form.national_rank"
                        />
                    </div>
                    <div class="vx-col sm:w-1/3 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="National Ranking Source"
                            v-model="form.national_ranking_source"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <vs-input
                            type="text"
                            class="w-full"
                            label="IELTS Score"
                            v-model="form.ielts_score"
                        />
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <vs-input
                            class="w-full"
                            label="Subject"
                            v-model="form.subject"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div
                        class="vx-col sm:w-1/2 w-full mt-4"
                        v-if="form.country_id == 3"
                    >
                        <vs-input
                            type="text"
                            class="w-full"
                            label="Cricos Code"
                            v-model="form.cricos_code"
                        />
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <div class="mt-4 mb-base">
                            <label class="text-sm"
                                >Is Scholarship Available?</label
                            >
                            <div class="mt-2">
                                <vs-radio
                                    v-model="form.is_scholarship_available"
                                    vs-value="scholarship_1"
                                    class="mr-4"
                                    >Yes</vs-radio
                                >
                                <vs-radio
                                    v-model="form.is_scholarship_available"
                                    vs-value="scholarship_0"
                                    class="mr-4"
                                    >No</vs-radio
                                >
                            </div>
                        </div>
                    </div>
                    <div class="vx-col sm:w-1/2 w-full mt-4">
                        <div class="mt-4 mb-base">
                            <label class="text-sm"
                                >Is Internship Available?</label
                            >
                            <div class="mt-2">
                                <vs-radio
                                    v-model="form.is_internship_available"
                                    vs-value="internship_1"
                                    class="mr-4"
                                    >Yes</vs-radio
                                >
                                <vs-radio
                                    v-model="form.is_internship_available"
                                    vs-value="internship_0"
                                    class="mr-4"
                                    >No</vs-radio
                                >
                            </div>
                        </div>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col sm:w-1/4 w-full mt-4">
                        <template v-if="image_preview">
                            <div class="img-container w-64">
                                <img
                                    :src="image_preview"
                                    alt="img"
                                    class="responsive"
                                />
                            </div>
                            <div class="modify-img flex mt-5">
                                <input
                                    type="file"
                                    class="hidden"
                                    ref="updateImgInput"
                                    @change="updateCurrImg"
                                    accept="image/*"
                                />
                                <vs-button
                                    class="danger mt-3 mb-4"
                                    size="small"
                                    @click="image_preview = null"
                                    >Remove Image</vs-button
                                >
                            </div>
                        </template>
                        <label class="text-sm">Upload Course Image</label>
                        <div class="upload-img mt-5">
                            <input
                                type="file"
                                class="hidden"
                                ref="uploadImgInput"
                                @change="updateCurrImg"
                                accept="image/*"
                            />
                            <vs-button @click="$refs.uploadImgInput.click()"
                                >Upload Image</vs-button
                            >
                        </div>
                    </div>
                </div>
                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full">
                        <label class="text-sm">English Requirements</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.english_requirements"
                        ></editor>
                    </div>
                </div>
                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full">
                        <label class="text-sm">Next Intake Details</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.next_intake_details"
                        ></editor>
                    </div>
                </div>
                <div class="vx-row mb-6 mt-4">
                    <div class="vx-col w-full">
                        <label class="text-sm">About Course</label>
                        <editor
                            :init="editorConfig"
                            v-model="form.course_for_you"
                        ></editor>
                    </div>
                </div>
                <div class="vx-row">
                    <div class="vx-col w-full">
                        <div
                            class="mt-8 flex flex-wrap items-center justify-end"
                        >
                            <vs-button
                                class="float-right button-with-loading"
                                @click.prevent="saveCourse()"
                                >Save Course</vs-button
                            >
                            <vs-button
                                class="ml-4 mt-2"
                                type="border"
                                color="warning"
                                @click="resetForm"
                                >Reset</vs-button
                            >
                        </div>
                    </div>
                </div>
            </form>
        </ValidationObserver>
    </vx-card>
      <not-authorized v-permission:unless="'courses_add_action'"></not-authorized>
    </div>
</template>

<script>
require("../../../vendor/tinymce.min.js");
import { AgGridVue } from "ag-grid-vue";
import Editor from "@tinymce/tinymce-vue";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";

export default {
    components: {
        AgGridVue,
        Editor,
        flatPickr
    },
    data() {
        return {
            editorConfig: {
                height: 300,
                menubar: true,
                plugins: [
                    "print preview powerpaste paste casechange searchreplace autolink autosave save directionality tinycomments mentions quickbars linkchecker emoticons advtable",
                    "advcode visualblocks visualchars fullscreen image link media mediaembed textpattern noneditable help formatpainter permanentpen",
                    "table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists checklist wordcount tinymcespellchecker a11ychecker imagetools pageembed charmap"
                ],
                toolbar:
                    "undo redo | formatselect | bold italic backcolor | \
                alignleft aligncenter alignright alignjustify | \
                bullist numlist outdent indent | removeformat | help"
            },
            configFromdateTimePicker: {
                minDate: new Date(),
                maxDate: null
            },
            image_preview: null,
            form: {
                image: null,
                title: null,
                study_level_id: null,
                subject: null,
                country_id: null,
                category_id: null,
                subcategory_id: null,
                university_id: this.$route.params.university,
                national_rank: null,
                start_date: null,
                qualification: null,
                english_requirements: null,
                next_intake_details: null,
                world_ranking: null,
                national_ranking_source: null,
                world_ranking_source: null,
                ielts_score: null,
                cricos_code: null,
                is_scholarship_available: "scholarship_0",
                is_internship_available: "internship_0",
                course_for_you: null
            },
            categories: [],
            subcategories: [],
            courses: [],
            studyLevels: [],
            countries: [],
            universities: []
        };
    },
    created() {
        this.getData();
    },
    methods: {
        updateCurrImg(input) {
            if (input.target.files && input.target.files[0]) {
                var reader = new FileReader();
                reader.onload = e => {
                    this.form.image = input.target.files[0];
                    this.image_preview = e.target.result;
                };
                reader.readAsDataURL(input.target.files[0]);
            }
        },
        onFromChange(selectedDates, dateStr, instance) {
            this.$set(this.configTodateTimePicker, "minDate", dateStr);
        },
        getData() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.index"), {
                    params: {
                        university: this.$route.params.university
                    }
                })
                .then(response => {
                    this.courses = response.data.courses;
                    this.studyLevels = response.data.study_levels;
                    this.countries = response.data.countries;
                    this.universities = response.data.universities;
                    this.categories = response.data.categories;
                    this.form.country_id = response.data.university.country_id;
                    this.$vs.loading.close();
                });
        },
        getSubCategories(category_id) {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .get(route("admin.courses.subcategories"), {
                    params: {
                        id: category_id
                    }
                })
                .then(response => {
                    this.subcategories = response.data;
                    this.$vs.loading.close();
                });
        },
        saveCourse() {
            this.$vs.loading({
                container: ".button-with-loading",
                scale: 0.45
            });
            this.$refs.form.validate().then(success => {
                if (!success) {
                    this.$vs.loading.close(
                        ".button-with-loading > .con-vs-loading"
                    );
                    return;
                }
                let rawData = JSON.stringify(this.form);
                let formData = new FormData();

                if (
                    typeof this.form.image !== "undefined" &&
                    this.form.image !== null
                ) {
                    formData.append(
                        "image",
                        this.form.image,
                        this.form.image.name
                    );
                }
                formData.append("data", rawData);
                axios
                    .post(route("admin.courses.store"), formData)
                    .then(response => {
                        if (response.data.status === true) {
                            this.ToasterSuccess(response.data.message);
                            this.$vs.loading.close(
                                ".button-with-loading > .con-vs-loading"
                            );
                            this.resetForm();
                        } else {
                            this.ToasterFailed("Something went wrong.");
                        }
                    })
                    .catch(err => {
                        if (err.response.status === 422) {
                            this.$refs.form.setErrors(err.response.data.errors);
                        }
                        this.ToasterFailed(err.response.data.message);
                        this.$vs.loading.close(
                            ".button-with-loading > .con-vs-loading"
                        );
                    });
            });
        },
        resetForm() {
            this.image_preview = null;
            var self = this;
            Object.keys(this.form).forEach(function(key, index) {
                if (key != "country_id" && key != "university_id") {
                    self.form[key] = null;
                }
            });
        },
        ToasterSuccess(message) {
            this.$vs.notify({
                title: "Success",
                text: message,
                color: "success",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-check-circle"
            });
        },
        ToasterFailed(message) {
            this.$vs.notify({
                title: "Failed",
                text: message,
                color: "danger",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-alert-circle"
            });
        }
    }
};
</script>
