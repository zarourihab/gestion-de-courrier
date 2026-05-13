<style>
h2 {
    font-family: "Times New Roman", serif;
    text-align: center;
    margin-bottom: 25px;
}

.search-line {
    text-align: center;
    margin-bottom: 45px;
}

.search-line input {
    width: 90px;
    height: 23px;
}

.search-line button {
    height: 27px;
}

.workflow-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #d8ecff;
}

.workflow-table th {
    background: #f5fbff;
    border: 1px solid #d6eaff;
    padding: 6px;
}

.workflow-table td {
    border: 1px solid white;
    padding: 6px;
    text-align: center;
}

.info-box {
    background: #d8ecff;
    padding: 12px;
    margin: 15px auto;
    max-width: 650px;
    border: 1px solid #c8e0f5;
}

button {
    padding: 5px 25px;
    border: 1px solid #777;
    background: #ddd;
    cursor: pointer;
}

select, input {
    height: 26px;
}
</style>

@if(session('success'))
    <div style="background:#d1fae5; padding:10px; margin-bottom:15px;">
        {{ session('success') }}
    </div>
@endif