<section>
	<h2>Basic CRUD Application</h2>
	<p>Click the buttons on datagrid toolbar to do crud actions.</p>

	<table
		id="dg"
		title="My Users"
		class="easyui-datagrid"
		style="width: 700px; height: 250px"
		url="models/select.php"
		toolbar="#toolbar"
		pagination="true"
		rownumbers="true"
		fitColumns="true"
		singleSelect="true"
	>
		<thead>
			<tr>
				<th field="estCedula" width="50">Cedula</th>
				<th field="estNombre" width="50">Nombre</th>
				<th field="estApellido" width="50">Apellido</th>
				<th field="estDireccion" width="50">Direccion</th>
				<th field="estTelefono" width="50">Telefono</th>
			</tr>
		</thead>
	</table>
	<div id="toolbar">
		<a
			href="javascript:void(0)"
			class="easyui-linkbutton"
			iconCls="icon-add"
			plain="true"
			onclick="newUser()"
			>New User</a
		>
		<a
			href="javascript:void(0)"
			class="easyui-linkbutton"
			iconCls="icon-edit"
			plain="true"
			onclick="editUser()"
			>Edit User</a
		>
		<a
			href="javascript:void(0)"
			class="easyui-linkbutton"
			iconCls="icon-remove"
			plain="true"
			onclick="destroyUser()"
			>Remove User</a
		>
		<a
			href="reporte.php"
			target="_blank"
			class="easyui-linkbutton"
			iconCls="icon-print"
			plain="true"
			>Reporte</a
		>
		<a
			href="reporte_jasper.php"
			target="_blank"
			class="easyui-linkbutton"
			iconCls="icon-print"
			plain="true"
			>Reporte Jasper</a
		>
	</div>

	<div
		id="dlg"
		class="easyui-dialog"
		style="width: 400px"
		data-options="closed:true,modal:true,border:'thin',buttons:'#dlg-buttons'"
	>
		<form
			id="fm"
			method="post"
			novalidate
			style="margin: 0; padding: 20px 50px"
		>
			<h3>Informacion del estudiante</h3>
			<div style="margin-bottom: 10px">
				<input
					name="estCedula"
					class="easyui-textbox"
					required="true"
					label="Cedula:"
					style="width: 100%"
				/>
			</div>
			<div style="margin-bottom: 10px">
				<input
					name="estNombre"
					class="easyui-textbox"
					required="true"
					label="Nombre:"
					style="width: 100%"
				/>
			</div>
			<div style="margin-bottom: 10px">
				<input
					name="estApellido"
					class="easyui-textbox"
					required="true"
					label="Apellido:"
					style="width: 100%"
				/>
			</div>
			<div style="margin-bottom: 10px">
				<input
					name="estDireccion"
					class="easyui-textbox"
					required="true"
					label="Direccion:"
					style="width: 100%"
				/>
			</div>
			<div style="margin-bottom: 10px">
				<input
					name="estTelefono"
					class="easyui-textbox"
					required="true"
					label="Telefono:"
					style="width: 100%"
				/>
			</div>
		</form>
	</div>
	<div id="dlg-buttons">
		<a
			href="javascript:void(0)"
			class="easyui-linkbutton c6"
			iconCls="icon-ok"
			onclick="saveUser()"
			style="width: 90px"
			>Save</a
		>
		<a
			href="javascript:void(0)"
			class="easyui-linkbutton"
			iconCls="icon-cancel"
			onclick="javascript: $('#dlg').dialog('close');"
			style="width: 90px"
			>Cancel</a
		>
	</div>
	<script type="text/javascript">
		var url;
		function newUser() {
			$("#dlg")
				.dialog("open")
				.dialog("center")
				.dialog("setTitle", "New User");
			$("#fm").form("clear");
			url = "models/insert.php";
		}
		function editUser() {
			var row = $("#dg").datagrid("getSelected");
			if (row) {
				$("#dlg")
					.dialog("open")
					.dialog("center")
					.dialog("setTitle", "Edit User");
				$("#fm").form("load", row);
				url = "models/update.php";
			}
		}
		function saveUser() {
			$("#fm").form("submit", {
				url: url,
				iframe: false,
				onSubmit: function () {
					return $(this).form("validate");
				},
				success: function (result) {
					var result = eval("(" + result + ")");
					if (result.errorMsg) {
						$.messager.show({
							title: "Error",
							msg: result.errorMsg,
						});
					} else {
						$("#dlg").dialog("close"); // close the dialog
						$("#dg").datagrid("reload"); // reload the user data
					}
				},
			});
		}
		function destroyUser() {
			var row = $("#dg").datagrid("getSelected");
			if (row) {
				$.messager.confirm(
					"Confirm",
					"Are you sure you want to destroy this user?",
					function (r) {
						if (r) {
							$.post(
								"models/delete.php",
								{ estCedula: row.estCedula },
								function (result) {
									if (result.success) {
										$("#dg").datagrid("reload"); // reload the user data
									} else {
										$.messager.show({
											// show error message
											title: "Error",
											msg: result.errorMsg,
										});
									}
								},
								"json",
							);
						}
					},
				);
			}
		}
	</script>
</section>