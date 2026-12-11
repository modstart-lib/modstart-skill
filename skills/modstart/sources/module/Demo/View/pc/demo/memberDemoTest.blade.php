{{--@DEMO Blade View|$_viewMemberFrame会员框架继承，section区块定义，ub-panel面板组件--}}
@extends($_viewMemberFrame)

@section('pageTitle','测试界面')

@section('memberBodyContent')
    <div class="ub-panel">
        <div class="head">
            <div class="title">测试界面</div>
        </div>
        <div class="body">
            <div>测试内容</div>
        </div>
    </div>
@endsection
