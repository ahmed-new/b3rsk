{!! view('admin.users.create', ['type' => $type ?? 'male', 'questionsByType' => $questionsByType ?? collect(), 'accountManagers' => $accountManagers ?? collect()])->render() !!}
