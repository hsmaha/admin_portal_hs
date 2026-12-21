export const helpers = {
    toasterSuccess(message) {
        $vs.notify({
            title: "Success",
            text: message,
            color: "success",
            iconPack: "feather",
            position: "top-right",
            icon: "icon-check-circle"
        });
    },
    toasterFailed(message) {
        $vs.notify({
            title: "Failed",
            text: message,
            color: "danger",
            iconPack: "feather",
            position: "top-right",
            icon: "icon-alert-circle"
        });
    },
    exportToExcel(dataObj, headersObj, fileName, cellAutoWidth, headerTitle,format) {
        import("@/vendor/Export2Excel").then(excel => {
            const data = this.formatJson(
                headersObj,
                dataObj
            );
            excel.export_json_to_excel({
                header: headerTitle,
                data,
                filename: fileName,
                autoWidth: cellAutoWidth,
                bookType: format
            });
            this.clearExportFields();
        });
    },
    clearExportFields() {

    },
    formatJson(filterVal, jsonData) {
        return jsonData.map(v =>

            filterVal.map(field => {
                if (field.includes('.')) {
                    var data = field.split('.');
                    if (v[data[0]] != null) {

                        if (v[data[0]][data[1]] != null && v[data[0]][data[1]][data[2]] != null) {
                            return v[data[0]][data[1]][data[2]];
                        }
                        return v[data[0]][data[1]];
                    }
                   
                }
                return v[field];
            })

        );
    },
    slugify(text) {
        return text.toString().toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-');
    },
    convertObjectToQueryString(obj){
        return Object.keys(obj)
         .map(key => `${key}=${obj[key]}`)
         .join('&');
     }
}
