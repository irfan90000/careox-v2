<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 class="card-title" v-if="sample">Edit Payroll</h4>
                                <h4 class="card-title" v-else>Add Payroll</h4>
                                <!-- <div class="header  mt-1" v-if="Object.keys(errors).length > 0">
                                    <div class="alert bg-rgba-danger alert-dismissible mb-2 message" role="alert">
                                        <div class="d-flex align-items-center" v-for="error in errors">
                                            <i class="bx bx-error"></i>
                                            <span>
                                                  <jet-input-error :message="error" class="mt-2 error "/>
                                            </span>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                            <div class="px-2 pb-1">
                                <hr class="line">
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form @submit.prevent="submit" class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group pt-1 pb-0 mb-0">
                                                <div class="col-md-3">
                                                    <label>Reference</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="reference_no" v-model="form.reference_no"
                                                           class="form-control"
                                                           name="reference_no">
                                                    <ErrorComponent input="reference_no"></ErrorComponent>
                                                </div>
                                            </div>

                                            <div class="row form-group pt-2 pb-0 mb-0">
                                                <div class="col-md-3">
                                                    <label>Payment From *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="date" id="from" v-model="form.from"
                                                           class="form-control"
                                                           name="from">
                                                    <ErrorComponent input="from"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group pt-2 pb-0 mb-0">
                                                <div class="col-md-3">
                                                    <label>Payment To *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="date" id="to" v-model="form.to"
                                                           class="form-control"
                                                           name="to">
                                                    <ErrorComponent input="to"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group pt-2 pb-0 mb-0">
                                                <div class="col-md-3">
                                                    <label>Working Days For This Month *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="number" id="total_working_days" v-model="form.total_working_days"
                                                           class="form-control"
                                                           name="total_working_days">
                                                    <ErrorComponent input="total_working_days"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1">
                                                    Save
                                                </button>
                                                <!-- <inertia-link :href="route('sample.index')" type="button"
                                                              class="btn btn-light-secondary mr-1 mb-1">
                                                    Back
                                                </inertia-link> -->
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "../../Layouts/AdminLayout";
import Label from "../../Jetstream/Label";
import JetInputError from './../../Jetstream/InputError'
import {useForm} from '@inertiajs/inertia-vue3'
import ErrorComponent from '../../components/ErrorComponent'

export default {
    name: "Create",
    props: ['payrolls'],
    components: {
        Label,
        AdminLayout,
        JetInputError,
        ErrorComponent,
    },
    setup() {
        const form = useForm({
           
            reference_no: '',
            from: '',
            to: '',
            total_working_days: '',
          
        })
        return {form}
    },
    data() {
        return {}
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Create Module";
        if (this.payrolls) {
            this.update = true;
            let data = this.payrolls;
            Object.assign(data, {
                '_method': 'PUT',
            })
            this.form = this.$inertia.form(data);
        }
    },
    methods: {
        submit() {
            if (this.update) {
                this.form.post(route('payrolls.update',))
            } else {
                this.form.post('/erp/payrolls')
            }
        },
    }
}
</script>

<style scoped>

.line {
    border-top: 1px dashed #C7CFD6;
    width: 100%;
}

.error {
    margin-top: 0px !important;
}


</style>
