@extends('backend.layout.master')
@section('content')

<section class="section register min-vh-80 d-flex flex-column align-items-center justify-content-center py-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-md-6 d-flex flex-column align-items-center justify-content-center">

        <div class="card mb-6">
          <div class="card-body">
            <h5 class="card-title">
              <center><strong>Website Setting</strong></center>
            </h5>

            <!-- Multi Columns Form -->
            <form class="row g-3" method="post" action="{{ route('backend.website.update') }}" enctype="multipart/form-data">
              @csrf

              <div class="col-md-6">
                <label for="inputName5" class="form-label">Company Name <span style="color:red;">*</span></label>
                <input type="text" class="form-control" name="company_name" value="{{ $landing_data['company_name'] }}" required>
              </div>

              <div class="col-md-6">
                <label for="inputName5" class="form-label">Company Logo Header</label>
                <img src="{{ $landing_data['company_logo_header'] }}" alt="Logo Header" width="100">
                <div class="pt-2">
                  <input type="file" id="upload" name="company_logo_header" accept="image/png, image/gif, image/jpeg" />
                </div>
              </div>

              <table>
                <tr>
                  <th>

                    <div class="text-center">
                      <button type="submit" class="btn btn-success">Update Website Details</button>

            </form><!-- End Multi Columns Form -->
            </th>
            <th>
              <form method="get" action="{{ route('backend.website.setting') }}">
                <div class="text-center">
                  <button type="submit" class="btn btn-secondary">Cancel </button>
                </div>
              </form>
          </div>

          </th>
          </tr>
          </table>

        </div>
      </div>

    </div>


  </div>
  </div>
  </div>
</section>

@endsection

<script>
  function toggleShippingOptions() {
    const selectedOption = document.querySelector('input[name="free_shipping_option"]:checked')?.value;
    const shippingSection = document.getElementById('shipping-option-section');
    const thresholdSection = document.getElementById('threshold-section');

    if (selectedOption === 'no_free') {
      shippingSection.style.display = 'block';
      thresholdSection.style.display = 'none';
    } else if (selectedOption === 'free') {
      shippingSection.style.display = 'none';
      thresholdSection.style.display = 'none';
    } else if (selectedOption === 'free_threshold') {
      shippingSection.style.display = 'block';
      thresholdSection.style.display = 'block';
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    toggleShippingOptions();

    const radios = document.querySelectorAll('input[name="free_shipping_option"]');
    radios.forEach(radio => {
      radio.addEventListener('change', toggleShippingOptions);
    });
  });
</script>