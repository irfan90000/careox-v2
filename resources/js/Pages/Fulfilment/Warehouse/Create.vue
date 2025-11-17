<template>
    <admin-layout>
        <div>
            <section id="basic-horizontal-layouts">
                <div class="row match-height">
                    <div class="col-md-9 col-12">
                        <div class="card">
                            <div class="card-header pb-0 mb-0">
                                <h4 class="card-title" v-if="warehouses">Edit Warehouse</h4>
                                <h4 class="card-title" v-else>Add Warehouse</h4>
                            </div>
                            <div class="px-2 pb-1">
                                <hr class="line">
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <form @submit.prevent="submit" class="form form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group pt-2">
                                                <div class="col-md-3">
                                                    <label>Warehouse Name *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="name" v-model="form.name"
                                                           class="form-control"
                                                           name="name" required>
                                                    <ErrorComponent input="name"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address Line 1 *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address_1" v-model="form.address_1"
                                                           class="form-control"
                                                           name="address_1" required>
                                                    <ErrorComponent input="address_1"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Address Line 2</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="address_2" v-model="form.address_2"
                                                           class="form-control"
                                                           name="address_2" required>
                                                    <ErrorComponent input="address_2"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>City*</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="city"
                                                           v-model="form.city"
                                                           class="form-control"
                                                           name="city" required>
                                                    <ErrorComponent input="city"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>County*</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="state"
                                                           v-model="form.state"
                                                           class="form-control"
                                                           name="county" required>
                                                    <ErrorComponent input="state"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>PostCode *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="postcode"
                                                           v-model="form.postcode"
                                                           class="form-control"
                                                           name="postcode" required>
                                                    <ErrorComponent input="postcode"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Country *</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <select class="form-select" v-model="form.country"
                                                            name="country">
                                                        <option value="">Select Country</option>
                                                        <option v-for="country in countries" :value="country.id" required>
                                                            {{ country.value }}
                                                        </option>
                                                    </select>
                                                    <ErrorComponent input="country"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <div class="col-md-3">
                                                    <label>Phone*</label>
                                                </div>
                                                <div class="col-md-6 form-group">
                                                    <input type="text" id="phone" v-model="form.phone"
                                                           class="form-control"
                                                           name="phone">
                                                    <ErrorComponent input="phone"></ErrorComponent>
                                                </div>
                                            </div>
                                            <div class="col-sm-11 d-flex justify-content-start px-0">
                                                <button type="submit" class="btn btn-primary mr-1 mb-1">
                                                    Save
                                                </button>
                                                <inertia-link :href="route('warehouses.index')" type="button"
                                                              class="btn btn-light-secondary mr-1 mb-1">
                                                    Back
                                                </inertia-link>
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
import AdminLayout from "../../../Layouts/AdminLayout";
import Label from "../../../Jetstream/Label";
import JetInputError from './../../../Jetstream/InputError'
import {useForm} from '@inertiajs/inertia-vue3'
import ErrorComponent from '../../../components/ErrorComponent'

export default {
    name: "Create",
    props: ['warehouse', 'countries', 'errors'],
    components: {
        Label,
        AdminLayout,
        JetInputError,
        ErrorComponent
    },
    setup() {
        const form = useForm({
            name: '',
            phone: '',
            address_1: '',
            address_2: '',
            country: '',
            city: '',
            state: '',
            postcode: '',
        })
        return {form}
    },
    data() {
        return {}
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Create Warehouses";
        if (this.warehouse) {
            this.update = true;
            let data = this.warehouse;
            Object.assign(data, {
                '_method': 'PUT',
            })
            this.form = this.$inertia.form(data);
            if (this.form.status == 1) {
                this.form.status = true;
            }
        }
    },
    methods: {
        submit() {
            if (this.update) {
                this.form.post(route('warehouse.update', this.warehouse.id))
            } else {
                this.form.post('/fulfilment/admin/warehouse',{
                    onError: errors => {
                    },
                    onSuccess:page => {
                    }
                })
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
