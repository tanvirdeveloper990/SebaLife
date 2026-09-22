<script setup>
import CustomersManager from '../components/CustomersManager.vue';
import { employeeHttp } from '../http';
</script>

<template>
    <CustomersManager :http="employeeHttp" :allow="{ create: true, edit: true, delete: true, purchase: true }" title="My Customers" />
</template>
